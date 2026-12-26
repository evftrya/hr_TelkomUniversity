<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Blast_Email extends Model
{
    use HasFactory;

    protected $table = 'blast_emails';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'from_key', 'from_email', 'recipient_type',
        'user_ids', 'external_emails',
        'has_excel', 'sheet_name', 'variable_headers', 'variables',
        'subject', 'body',
        'attachment_type', 'attachment_url', 'attachment_path',
        'attachment_name', 'attachment_size', 'attachment_mime',
        'recipients',
        'status', 'total_recipients', 'sent_count', 'failed_count',
        'created_by', 'sent_at', 'last_sent_attempt_at',
        'internal_email_type', 'custom_default', 'user_email_targets',
    ];

    protected $casts = [
        'user_ids' => 'array',
        'external_emails' => 'array',
        'variable_headers' => 'array',
        'variables' => 'array',
        'recipients' => 'array',
        'has_excel' => 'boolean',
        'total_recipients' => 'integer',
        'sent_count' => 'integer',
        'failed_count' => 'integer',
        'sent_at' => 'datetime',
        'last_sent_attempt_at' => 'datetime',
        'user_email_targets' => 'array',
        'id' => 'string',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public static function getUsers()
    {
        $users = User::selectRaw('id, nama_lengkap as name, email_institusi, email_pribadi')
            ->with('jabatan.formasi.bagian')
            ->get();

        $data = $users->map(function ($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email_institusi' => $user->email_institusi,
                'email_pribadi' => $user->email_pribadi,

                'units' => $user->jabatan
                    ->map(fn ($jabatan) => $jabatan->formasi?->bagian?->position_name)
                    ->filter()
                    ->unique()
                    ->values()
                    ->toArray(),
            ];
        });

        return $data->toArray();
    }

    // ============ INISIALISASI ============

    /**
     * Bangun array recipients dari input user & Excel.
     * Panggil sekali setelah create, atau saat re-init.
     *
     * Sesuai spec:
     *  - Internal: email + nama dari DB, kategori eksplisit
     *  - External: email dari user input, nama kosong, kategori External
     *  - Cocokkan Excel berdasarkan email (bukan urutan baris)
     *  - Variabel {nama} internal dari DB (tidak boleh ditimpa Excel)
     *  - Variabel {nama} external kosong
     *  - Normalisasi key variabel (case-insensitive, tanpa separator)
     *  - Perlindungan riwayat: status/attempts/variables lama dipertahankan bila email sama
     */
    public function initRecipients(): void
    {
        $recipients = [];
        $seq = 0;
        $emailMap = [];

        $normalizeEmail = static function ($email): string {
            return strtolower(trim((string) $email));
        };

        $normalizeVarKey = static function ($key): string {
            return strtolower(preg_replace('/[\s_\-]+/', '', trim((string) $key)));
        };

        /*
        |--------------------------------------------------------------------------
        | Ambil snapshot recipients lama untuk perlindungan riwayat
        |--------------------------------------------------------------------------
        */
        $existingMap = [];
        $wasEverProcessed = false;

        foreach ($this->recipients ?? [] as $old) {
            if (!is_array($old)) {
                continue;
            }
            $normEmail = $normalizeEmail($old['email'] ?? '');
            if ($normEmail !== '') {
                $existingMap[$normEmail] = $old;
            }
            if (($old['status'] ?? 'pending') !== 'pending') {
                $wasEverProcessed = true;
            }
        }

        $addRecipient = function (array $recipient) use (
            &$recipients,
            &$emailMap,
            &$seq,
            $normalizeEmail
        ) {
            $email = trim((string) ($recipient['email'] ?? ''));
            $normalized = $normalizeEmail($email);

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw ValidationException::withMessages([
                    'recipients' => "Alamat email tidak valid: {$email}",
                ]);
            }

            if (isset($emailMap[$normalized])) {
                throw ValidationException::withMessages([
                    'recipients' => "Email {$email} terduplikasi. Satu alamat email hanya boleh digunakan satu kali.",
                ]);
            }

            $emailMap[$normalized] = true;

            $recipients[] = array_merge([
                'id' => ++$seq,
                'email' => $email,
                'name' => '',
                'user_id' => null,
                'target' => null,
                'category' => '',
                'variables' => [],
                'status' => 'pending',
                'delivery_status' => 'pending',
                'attempts' => 0,
                'error_message' => null,
                'message_id' => null,
                'sent_at' => null,
            ], $recipient, [
                'id' => $seq,
                'email' => $email,
            ]);
        };

        /*
        |--------------------------------------------------------------------------
        | 1. PENERIMA INTERNAL
        |--------------------------------------------------------------------------
        */

        $recipientType = $this->recipient_type ?? 'internal';

        if (in_array($recipientType, ['internal', 'both'], true)) {
            $userIds = array_values(array_unique(
                array_map('strval', $this->user_ids ?? [])
            ));

            $users = User::query()
                ->whereIn('id', $userIds)
                ->get();

            $targets = is_array($this->user_email_targets)
                ? $this->user_email_targets
                : [];

            foreach ($users as $user) {
                $emailType = $this->internal_email_type ?? 'institusi';

                if ($emailType === 'custom') {
                    $emailType = $targets[(string) $user->id]
                        ?? $this->custom_default
                        ?? 'institusi';
                }

                if ($emailType === 'institusi') {
                    $email = trim((string) ($user->email_institusi ?? ''));
                    $category = 'Internal (Institusi)';
                } elseif ($emailType === 'pribadi') {
                    $email = trim((string) ($user->email_pribadi ?? ''));
                    $category = 'Internal (Pribadi)';
                } else {
                    continue;
                }

                if ($email === '') {
                    throw ValidationException::withMessages([
                        'user_ids' => "Email {$emailType} milik {$user->nama_lengkap} belum tersedia.",
                    ]);
                }

                $addRecipient([
                    'email' => $email,
                    'name' => $user->nama_lengkap ?? '',
                    'user_id' => $user->id,
                    'target' => $emailType,
                    'category' => $category,
                ]);
            }

            if (!empty($userIds) && $users->count() !== count($userIds)) {
                throw ValidationException::withMessages([
                    'user_ids' => 'Terdapat pengguna yang tidak ditemukan.',
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 2. PENERIMA EXTERNAL
        |--------------------------------------------------------------------------
        */

        if (in_array($recipientType, ['external', 'both'], true)) {
            foreach (($this->external_emails ?? []) as $email) {
                $email = trim((string) $email);

                if ($email === '') {
                    continue;
                }

                $addRecipient([
                    'email' => $email,
                    'name' => '',
                    'user_id' => null,
                    'target' => null,
                    'category' => 'External',
                ]);
            }
        }

        if (empty($recipients)) {
            throw ValidationException::withMessages([
                'recipients' => 'Minimal harus ada satu penerima email.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 3. COCOKKAN DATA EXCEL BERDASARKAN EMAIL
        |--------------------------------------------------------------------------
        */

        $excelRows = is_array($this->variables) ? $this->variables : [];
        $headers = is_array($this->variable_headers) ? $this->variable_headers : [];

        if ($this->has_excel) {
            if (empty($excelRows)) {
                throw ValidationException::withMessages([
                    'variables' => 'Data Excel belum tersedia atau kosong.',
                ]);
            }

            $headerMap = [];

            foreach ($headers as $header) {
                $normalizedHeader = $normalizeVarKey($header);
                $headerMap[$normalizedHeader] = (string) $header;
            }

            if (!isset($headerMap['email'])) {
                throw ValidationException::withMessages([
                    'variables' => 'Kolom email wajib tersedia dalam template Excel.',
                ]);
            }

            if (!isset($headerMap['nama'])) {
                throw ValidationException::withMessages([
                    'variables' => 'Kolom nama wajib tersedia dalam template Excel.',
                ]);
            }

            $excelMap = [];

            foreach ($excelRows as $index => $row) {
                if (!is_array($row)) {
                    throw ValidationException::withMessages([
                        'variables' => 'Format baris Excel tidak valid.',
                    ]);
                }

                $email = trim((string) ($row[$headerMap['email']] ?? ''));
                $normalized = $normalizeEmail($email);

                if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    throw ValidationException::withMessages([
                        'variables' => 'Email pada baris Excel ke-' . ($index + 2) . ' kosong atau tidak valid.',
                    ]);
                }

                if (isset($excelMap[$normalized])) {
                    throw ValidationException::withMessages([
                        'variables' => "Email {$email} ditemukan lebih dari satu kali di Excel.",
                    ]);
                }

                $excelMap[$normalized] = $row;
            }

            /*
             * Cocokkan setiap penerima ke baris Excel by email.
             */
            foreach ($recipients as &$recipient) {
                $normalized = $normalizeEmail($recipient['email']);

                if (!isset($excelMap[$normalized])) {
                    throw ValidationException::withMessages([
                        'variables' => "Email {$recipient['email']} belum tersedia di Excel.",
                    ]);
                }

                $row = $excelMap[$normalized];

                // Normalisasi key: lowercase + tanpa separator.
                $normalizedRow = [];
                foreach ($row as $key => $value) {
                    $normKey = $normalizeVarKey($key);
                    $normalizedRow[$normKey] = $value;
                }

                $recipient['variables'] = $normalizedRow;

                /*
                 * Override {nama}:
                 *  - External: kosong
                 *  - Internal: dari DB (tidak boleh ditimpa Excel)
                 */
                if (($recipient['category'] ?? '') === 'External') {
                    $recipient['variables']['nama'] = '';
                } else {
                    $recipient['variables']['nama'] = $recipient['name'] ?? '';
                }
            }
            unset($recipient);

            /*
             * Tolak email tambahan di Excel yang tidak terdaftar sebagai penerima.
             */
            $selectedEmails = array_fill_keys(array_keys($emailMap), true);

            foreach ($excelMap as $email => $row) {
                if (!isset($selectedEmails[$email])) {
                    throw ValidationException::withMessages([
                        'variables' => "Email {$row[$headerMap['email']]} di Excel bukan penerima yang dipilih.",
                    ]);
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 4. PERLINDUNGAN RIWAYAT
        |--------------------------------------------------------------------------
        | Untuk email yang sama, pertahankan status/attempts/variables lama.
        | Status pengiriman, bounce, dan variabel tersimpan tidak boleh hilang.
        |--------------------------------------------------------------------------
        */

        foreach ($recipients as &$recipient) {
            $normalized = $normalizeEmail($recipient['email']);

            if (isset($existingMap[$normalized])) {
                $old = $existingMap[$normalized];

                // Pertahankan status pengiriman
                $recipient['status'] = $old['status'] ?? 'pending';
                $recipient['delivery_status'] = $old['delivery_status'] ?? 'pending';
                $recipient['attempts'] = $old['attempts'] ?? 0;
                $recipient['error_message'] = $old['error_message'] ?? null;
                $recipient['message_id'] = $old['message_id'] ?? null;
                $recipient['sent_at'] = $old['sent_at'] ?? null;

                // Pertahankan variabel lama bila tidak ada Excel baru
                if (empty($recipient['variables']) && !empty($old['variables'])) {
                    $recipient['variables'] = $old['variables'];
                }
            }
        }
        unset($recipient);

        /*
        |--------------------------------------------------------------------------
        | 5. SIMPAN
        |--------------------------------------------------------------------------
        */

        $this->recipients = $recipients;
        $this->total_recipients = count($recipients);

        // Jangan reset statistik kalau sudah pernah diproses.
        if (!$wasEverProcessed) {
            $this->sent_count = 0;
            $this->failed_count = 0;
        }

        $this->save();
    }

    // ============ IN-MEMORY PATCH ============

    public function patchRecipientInMemory(int $recipientId, array $patch): void
    {
        $list = $this->recipients ?? [];
        foreach ($list as &$r) {
            if (($r['id'] ?? null) === $recipientId) {
                $r = array_merge($r, $patch);
                break;
            }
        }
        unset($r);
        $this->recipients = $list;
    }

    // ============ RESEND SUPPORT ============

    /**
     * Reset recipients untuk kirim ulang.
     *
     * @param  string  $mode  'pending' = hanya yang bukan 'sent'; 'all' = semua
     */
    public function resetRecipientsForResend(string $mode = 'pending'): void
    {
        $list = $this->recipients ?? [];
        foreach ($list as &$r) {
            $status = $r['status'] ?? 'pending';
            $shouldReset = ($mode === 'all') || ($mode === 'pending' && $status !== 'sent');

            if ($shouldReset) {
                $r['status'] = 'pending';
                $r['attempts'] = 0;
                $r['error_message'] = null;
                $r['sent_at'] = null;
                // message_id dipertahankan - hanya referensi historis
                // variables TIDAK disentuh - tetap gunakan data tersimpan
            }
        }
        unset($r);

        $this->recipients = $list;
        $this->status = 'queued';
        $this->sent_count = 0;
        $this->failed_count = 0;
        $this->sent_at = null;
        $this->last_sent_attempt_at = now();
        $this->save();
    }

    // ============ PROGRESS ============

    public function refreshProgress(): self
    {
        $list = $this->recipients ?? [];
        $total = count($list);
        $sent = 0;
        $failed = 0;
        $pending = 0;
        $sending = 0;

        foreach ($list as $r) {
            match ($r['status'] ?? 'pending') {
                'sent' => $sent++,
                'failed' => $failed++,
                'sending' => $sending++,
                default => $pending++,
            };
        }

        if ($this->status === 'draft') {
            // draft tetap draft, jangan diubah
        } elseif ($total === 0) {
            $this->status = 'failed';
        } elseif ($pending > 0 || $sending > 0) {
            $this->status = 'sending';
        } elseif ($sent === $total) {
            $this->status = 'sent';
            if (! $this->sent_at) {
                $this->sent_at = now();
            }
        } elseif ($sent > 0 || $failed > 0) {
            $this->status = 'partial';
        } else {
            $this->status = 'failed';
        }

        $this->total_recipients = $total;
        $this->sent_count = $sent;
        $this->failed_count = $failed;

        return $this;
    }

    public function saveProgress(): void
    {
        $this->refreshProgress();
        $this->save();
    }

    // ============ HELPERS ============

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function canSend(): bool
    {
        return $this->status === 'draft';
    }

    public function canResend(): bool
    {
        return in_array($this->status, ['sent', 'partial', 'failed'], true);
    }

    public function hasPendingOrFailed(): bool
    {
        foreach ($this->recipients ?? [] as $r) {
            if (($r['status'] ?? 'pending') !== 'sent') {
                return true;
            }
        }

        return false;
    }

    public function isFullySent(): bool
    {
        return $this->status === 'sent'
            && $this->total_recipients > 0
            && $this->sent_count === $this->total_recipients;
    }

    public function progressPercent(): int
    {
        if ($this->total_recipients === 0) {
            return 0;
        }

        return (int) floor((($this->sent_count + $this->failed_count) / $this->total_recipients) * 100);
    }

    public function recipientsByStatus(string $status): array
    {
        return array_values(array_filter(
            $this->recipients ?? [],
            fn ($r) => ($r['status'] ?? 'pending') === $status
        ));
    }

    public function summary(): array
    {
        $pending = 0;
        foreach ($this->recipients ?? [] as $r) {
            if (in_array($r['status'] ?? 'pending', ['pending', 'sending'], true)) {
                $pending++;
            }
        }

        return [
            'total' => $this->total_recipients,
            'sent' => $this->sent_count,
            'failed' => $this->failed_count,
            'pending' => $pending,
            'status' => $this->status,
            'progress' => $this->progressPercent(),
            'fully_sent' => $this->isFullySent(),
            'can_send' => $this->canSend(),
            'can_resend' => $this->canResend(),
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function ConvertBlast()
    {
        return self::all()->map(function ($blast) {

            $recipients = is_array($blast->recipients)
                ? $blast->recipients
                : (json_decode($blast->recipients ?? '[]', true) ?? []);

            $externalEmails = is_array($blast->external_emails)
                ? $blast->external_emails
                : (json_decode($blast->external_emails ?? '[]', true) ?? []);

            if (empty($recipients) && ! empty($externalEmails)) {
                $recipients = collect($externalEmails)->map(
                    fn ($email, $i) => [
                        'id' => $i + 1,
                        'email' => $email,
                        'name' => null,
                        'target' => null,
                        'category' => 'External',
                        'status' => 'pending',
                        'attempts' => 0,
                    ]
                )->toArray();
            }

            $recipients = collect($recipients)->map(fn ($r) => [

                'id' => $r['id'] ?? null,
                'user_id' => $r['user_id'] ?? null,
                'name' => $r['name'] ?? null,
                'email' => $r['email'] ?? null,

                'target' => $r['target'] ?? null,

                'category' => $r['category'] ?? (
                    ! empty($r['user_id'])
                        ? (($r['target'] ?? '') === 'pribadi'
                            ? 'Internal (Pribadi)'
                            : 'Internal (Institusi)')
                        : 'External'
                ),

                'status' => $r['status'] ?? 'pending',
                'sentAt' => $r['sent_at'] ?? null,
                'attempts' => $r['attempts'] ?? 0,
                'error_message' => $r['error_message'] ?? null,

            ])->values();

            $total = $blast->total_recipients ?? $recipients->count();
            $sent = $blast->sent_count ?? $recipients->where('status', 'sent')->count();
            $failed = $blast->failed_count ?? $recipients->where('status', 'failed')->count();

            $hasPendingOrFailed = $recipients->contains(
                fn ($r) => in_array($r['status'], ['pending', 'failed'])
            );

            $attachment = [
                'type' => $blast->attachment_type ?? 'none',
            ];

            if ($blast->attachment_type === 'url') {
                $attachment['url'] = $blast->attachment_url;
            }

            if ($blast->attachment_type === 'file') {
                $attachment['url'] = $blast->attachment_url;
                $attachment['path'] = $blast->attachment_path;
                $attachment['name'] = $blast->attachment_name;
                $attachment['size'] = $blast->attachment_size;
                $attachment['mime'] = $blast->attachment_mime;
            }

            return [
                'id' => $blast->id,
                'subject' => $blast->subject,
                'from' => $blast->from_email,
                'body' => $blast->body,
                'attachment' => $attachment,

                'status' => $blast->status,
                'totalRecipients' => $total,
                'sentCount' => $sent,
                'failedCount' => $failed,

                'createdAt' => $blast->created_at,
                'createdBy' => $blast->created_by,

                'canSend' => $blast->status === 'draft',

                'canResend' => in_array($blast->status, ['partial', 'failed', 'sent'])
                    && $hasPendingOrFailed,

                'hasPendingOrFailed' => $hasPendingOrFailed,

                'recipients' => $recipients->toArray(),
            ];

        })->values()->toArray();
    }
}

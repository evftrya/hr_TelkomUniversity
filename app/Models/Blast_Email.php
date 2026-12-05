<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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

    public static function getUsers(){
        $users = User::selectRaw('id, nama_lengkap as name, email_institusi, email_pribadi')->with('jabatan.formasi.bagian')->get();

        $data = $users->map(function ($user) {
            return [
                'id'                => $user->id,
                'name'              => $user->name,
                'email_institusi'    => $user->email_institusi,
                'email_pribadi'      => $user->email_pribadi,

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

    /** Bangun array recipients dari input user & Excel. Panggil sekali setelah create. */
    public function initRecipients(): void
    {
        $recipients = [];
        $seq = 0;

        // === Prioritas 1: Kalau ada variables (dari upload Excel) → pakai itu ===
        if (! empty($this->variables) && is_array($this->variables)) {
            $headers  = array_map('strtolower', $this->variable_headers ?? []);
            $emailCol = collect($headers)->first(fn ($h) => $h === 'email');
            $nameCol  = collect($headers)->first(fn ($h) => in_array($h, ['nama', 'name'], true));

            foreach ($this->variables as $row) {
                $rowLower = array_change_key_case($row, CASE_LOWER);
                $email = trim($rowLower[$emailCol ?? 'email'] ?? '');
                if (! $email) continue;

                $recipients[] = [
                    'id' => ++$seq,
                    'email' => $email,
                    'user_id' => null,
                    'name' => $rowLower[$nameCol ?? 'nama'] ?? null,
                    'target' => null,
                    'variables' => $row,
                    'status' => 'pending',
                    'attempts' => 0,
                    'error_message' => null,
                    'message_id' => null,
                    'sent_at' => null,
                ];
            }
        }
        // === Prioritas 2: Bangun dari user_ids + external_emails ===
        else {
            if (in_array($this->recipient_type, ['internal', 'both'], true)) {
                $users = User::whereIn('id', $this->user_ids ?? [])->get();
                $type    = $this->internal_email_type ?? 'institusi';
                $default = $this->custom_default ?? 'institusi';
                $targets = $this->user_email_targets ?? [];

                foreach ($users as $u) {
                    $target = match ($type) {
                        'institusi' => 'institusi',
                        'pribadi'   => 'pribadi',
                        'custom'    => $targets[$u->id] ?? $default,
                        default     => 'institusi',
                    };

                    if ($target === 'institusi' && ! empty($u->email)) {
                        $recipients[] = [
                            'id' => ++$seq, 'email' => $u->email, 'user_id' => $u->id,
                            'name' => $u->name, 'target' => 'institusi',
                            'variables' => null, 'status' => 'pending', 'attempts' => 0,
                            'error_message' => null, 'message_id' => null, 'sent_at' => null,
                        ];
                    } elseif ($target === 'pribadi' && ! empty($u->email_pribadi)) {
                        $recipients[] = [
                            'id' => ++$seq, 'email' => $u->email_pribadi, 'user_id' => $u->id,
                            'name' => $u->name, 'target' => 'pribadi',
                            'variables' => null, 'status' => 'pending', 'attempts' => 0,
                            'error_message' => null, 'message_id' => null, 'sent_at' => null,
                        ];
                    }
                }
            }

            if (in_array($this->recipient_type, ['external', 'both'], true)) {
                foreach (($this->external_emails ?? []) as $email) {
                    if (! $email) continue;
                    $recipients[] = [
                        'id' => ++$seq, 'email' => $email, 'user_id' => null,
                        'name' => null, 'target' => null, 'variables' => null,
                        'status' => 'pending', 'attempts' => 0,
                        'error_message' => null, 'message_id' => null, 'sent_at' => null,
                    ];
                }
            }
        }

        $this->recipients = $recipients;
        $this->total_recipients = count($recipients);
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
                // message_id dipertahankan — hanya referensi historis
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

        // Status final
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

            // Fallback recipients
            if (empty($recipients) && !empty($externalEmails)) {
                $recipients = collect($externalEmails)->map(
                    fn ($email, $i) => [
                        'id' => $i + 1,
                        'email' => $email,
                        'name' => null,
                        'status' => 'pending',
                        'attempts' => 0,
                    ]
                )->toArray();
            }

            $recipients = collect($recipients)->map(fn ($r) => [
                'id' => $r['id'] ?? null,
                'name' => $r['name'] ?? $r['target'] ?? null,
                'email' => $r['email'] ?? null,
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

        // return $blasts->map(function ($blast) {


        // })->values()->toArray();
    }


}

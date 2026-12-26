<?php

namespace App\Http\Controllers;

use App\Jobs\CheckBlastBounces;
use App\Models\Blast_Email;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class BlastEmailController extends Controller
{
    public string $aksi = 'Blast Email';

    // ============ VIEW ============

    public function index()
    {
        $blasts = Blast_Email::with(['creator:id,nama_lengkap'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($b) {
                // Tentukan kategori penerima berdasarkan data Create.
                $recipientType = $b->recipient_type;
                $internalEmailType = $b->internal_email_type;

                if ($recipientType === 'external') {
                    $recipientCategory = 'External';
                } elseif ($recipientType === 'internal') {
                    $recipientCategory = match ($internalEmailType) {
                        'institusi' => 'Internal (Institusi)',
                        'pribadi' => 'Internal (Pribadi)',
                        'custom' => 'Internal (Custom)',
                        default => 'Internal',
                    };
                } elseif ($recipientType === 'both') {
                    $recipientCategory = 'External + Internal';

                    if ($internalEmailType === 'institusi') {
                        $recipientCategory .= ' (Institusi)';
                    } elseif ($internalEmailType === 'pribadi') {
                        $recipientCategory .= ' (Pribadi)';
                    } elseif ($internalEmailType === 'custom') {
                        $recipientCategory .= ' (Custom)';
                    }
                } else {
                    $recipientCategory = 'Tidak diketahui';
                }

                return [
                    'id' => $b->id,
                    'subject' => $b->subject,
                    'from' => $b->from_email,
                    'body' => $b->body,
                    'attachment' => $this->formatAttachment($b),
                    'status' => $b->status,
                    'totalRecipients' => $b->total_recipients,
                    'sentCount' => $b->sent_count,
                    'failedCount' => $b->failed_count,
                    'createdAt' => $b->created_at?->format('Y-m-d H:i'),
                    'createdBy' => $b->creator?->name ?? 'Sistem',

                    // Informasi kategori penerima.
                    'recipientType' => $recipientType,
                    'internalEmailType' => $internalEmailType,
                    'recipientCategory' => $recipientCategory,

                    'canSend' => $b->canSend(),
                    'canResend' => $b->canResend(),
                    'hasPendingOrFailed' => $b->hasPendingOrFailed(),
                    'recipients' => $b->recipients ?? [],
                ];
            });

        $this->MakeLog('User Mengakses Halaman List Data '.$this->aksi);

        return view('others.blast-email.list', compact('blasts'));
    }

    public function new()
    {
        // Format user sesuai yang dibutuhkan HTML:
        //   { id, name, email_institusi, email_pribadi, units: [] }
        $users = User::all()->sortBy('name')->values()->map(function ($u) {
            return [
                'id' => $u->id,
                'name' => $u->name,
                'email_institusi' => $u->email_institusi ?? '',
                'email_pribadi' => $u->email_pribadi ?? '',
                'units' => method_exists($u, 'units')
                    ? $u->units->pluck('name')->toArray()
                    : (is_array($u->units ?? null) ? $u->units : []),
            ];
        });
        $people = Blast_Email::getUsers();

        $emailWrapper = $this->getEmailWrapper();

        $this->MakeLog('User Mengakses Halaman Tambah Data '.$this->aksi);

        $route = view('others.blast-email.create', compact('users', 'emailWrapper', 'people'));

        return $this->CekReview($route, '1L2', 'MELIHAT DATA BLAST EMAIL');
    }

    /** Ambil wrapper (header+footer) dari file. */
    protected function getEmailWrapper(): string
    {
        static $wrapper = null;
        if ($wrapper !== null) {
            return $wrapper;
        }

        // Ubah path ke folder emails tempat kamu menyimpan template .html
        $path = resource_path('views/email/blast-email.blade.php');

        $wrapper = File::exists($path) ? File::get($path) : $this->fallbackTemplate();

        return $wrapper;
    }

    /** Bungkus body user dengan wrapper. */
    protected function wrapWithTemplate(string $bodyHtml): string
    {
        // Regex case-insensitive untuk replace {{BODY}}
        return preg_replace('/\{\{\s*BODY\s*\}\}/i', $bodyHtml, $this->getEmailWrapper());
    }

    // ============ CREATE ============

    public function create(Request $request)
    {
        $validation = $this->validation($request);
        $validated = $request->validate($validation[0], $validation[1], $validation[2]);
        $this->validateConditional($validated);

        DB::beginTransaction();
        try {
            // ---- Attachment ----
            $attachment = [];
            if (($validated['attachment_type'] ?? null) === 'file' && $request->hasFile('attachment_file')) {
                $file = $request->file('attachment_file');
                $attachment = [
                    'attachment_path' => $file->store('blasts', 'local'),
                    'attachment_name' => $file->getClientOriginalName(),
                    'attachment_size' => $file->getSize(),
                    'attachment_mime' => $file->getMimeType(),
                ];
            }

            // ---- Parse JSON fields (bisa datang sebagai string dari hidden input) ----
            $variables = $this->decodeJsonField($validated['variables'] ?? null);
            $variableHeaders = $this->decodeJsonField($validated['variable_headers'] ?? null);
            $userEmailTargets = $this->decodeJsonField($validated['user_email_targets'] ?? null);

            // has_excel = valid Excel (ada rows DAN ada headers)
            $hasExcel = ! empty($variables) && ! empty($variableHeaders);

            // ---- Buat blast ----
            $blast = Blast_Email::create(array_merge($validated, $attachment, [
                'variables' => $variables ?: null,
                'variable_headers' => $variableHeaders ?: null,
                'user_email_targets' => $userEmailTargets ?: [],
                'internal_email_type' => $validated['internal_email_type'] ?? 'institusi',
                'custom_default' => $validated['custom_default'] ?? 'institusi',
                'has_excel' => $hasExcel,
                'created_by' => $request->user()?->id,
                'status' => 'draft',
            ]));

            $blast->initRecipients();

            // Pastikan data penerima berhasil disimpan.
            $blast->refresh();

            if (
                $request->input('action') === 'send' &&
                empty($blast->recipients)
            ) {
                throw new \Exception('Email Blast gagal diproses karena daftar penerima tidak berhasil disimpan..');
            }

            // ---- Kirim langsung kalau mode send ----
            $mode = $request->input('action', 'draft');
            if ($mode === 'send') {
                $this->sendAll($blast);
            }

            DB::commit();
            $this->MakeLog('User Menambahkan Data '.$this->aksi, ['data' => $blast]);

            $msg = $mode === 'send'
                ? 'Email Blast berhasil disimpan dan sedang dalam proses pengiriman. Pantau status pengiriman melalui halaman History.'
                : 'Email blast berhasil disimpan sebagai draft.';

            $route = redirect(route('blast-email.list'))->with('success', $msg);

            return $this->CekReview($route, '1L1', 'MENAMBAH DATA BLAST EMAIL');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->MakeLog('User Gagal Menambahkan Data '.$this->aksi, ['alasan' => $e->getMessage()]);

            return redirect()
                ->back()
                ->withInput($request->all())
                ->with('error_alert', $e->getMessage())
                ->with('email_blast_system_failure', true);
        }
    }

    /** Helper: decode field yang mungkin datang sebagai JSON string atau sudah array. */
    protected function decodeJsonField($value): array
    {
        if (is_array($value)) {
            return $value;
        }
        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);

            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    // ============ SEND DRAFT ============

    public function send($idBlast)
    {
        try {
            $blast = Blast_Email::findOrFail($idBlast);
        } catch (\Exception $e) {
            return $this->handleRedirectBack()->with('error_alert', 'Data Email Blast Tidak Ditemukan!.');
        }

        if (! $blast->canSend()) {
            return $this->handleRedirectBack()->with('error_alert', 'Email blast ini sudah pernah dikirim.');
        }

        DB::beginTransaction();
        try {
            if (empty($blast->recipients)) {
                $blast->initRecipients();
                $blast->refresh();
            }

            $this->sendAll($blast);

            DB::commit();
            $this->MakeLog('User Mengirim Data '.$this->aksi, ['data' => $blast]);

            $route = redirect(route('blast-email.list'))->with('success', 'Email blast berhasil dikirim.');

            return $this->CekReview($route, '1L3', 'MENGIRIM EMAIL BLAST');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->MakeLog('User Gagal Mengirim Data '.$this->aksi, ['alasan' => $e->getMessage()]);

            return $this->handleRedirectBack()->with('error_alert', $e->getMessage());
        }
    }

    // ============ RESEND ============

    public function resend(Request $request, $idBlast)
    {
        try {
            $blast = Blast_Email::findOrFail($idBlast);
        } catch (\Exception $e) {
            return $this->handleRedirectBack()->with('error_alert', 'Data Email Blast Tidak Ditemukan!.');
        }

        if (! $blast->canResend()) {
            return $this->handleRedirectBack()->with('error_alert', 'Email blast ini belum pernah dikirim.');
        }

        $mode = $request->input('mode', 'pending');
        if (! in_array($mode, ['pending', 'all'], true)) {
            return $this->handleRedirectBack()->with('error_alert', 'Mode kirim ulang tidak valid.');
        }

        DB::beginTransaction();
        try {
            $blast->resetRecipientsForResend($mode);
            $this->sendAll($blast);

            DB::commit();
            $this->MakeLog('User Mengirim Ulang Data '.$this->aksi, ['data' => $blast, 'mode' => $mode]);

            $msg = $mode === 'all'
                ? 'Email blast berhasil dikirim ulang ke semua penerima.'
                : 'Email blast berhasil dikirim ulang ke penerima yang belum berhasil.';

            $route = redirect(route('blast-email.list'))->with('success', $msg);

            return $this->CekReview($route, '1L4', 'MENGIRIM ULANG EMAIL BLAST');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->MakeLog('User Gagal Mengirim Ulang Data '.$this->aksi, ['alasan' => $e->getMessage()]);

            return $this->handleRedirectBack()->with('error_alert', $e->getMessage());
        }
    }

    // ============ DESTROY ============

    public function destroy($idBlast)
    {
        try {
            $blast = Blast_Email::findOrFail($idBlast);

            if ($blast->status === 'sending') {
                return $this->handleRedirectBack()->with('error_alert', 'Email blast sedang dikirim, tidak bisa dihapus.');
            }

            $old = $blast->toArray();
            $blast->delete();

            $this->MakeLog('User Menghapus Data '.$this->aksi, ['data lama' => $old]);

            return $this->handleRedirectBack()->with('success', 'Email blast berhasil dihapus.');

        } catch (\Exception $e) {
            $this->MakeLog('User Gagal Menghapus Data '.$this->aksi, ['alasan' => $e->getMessage()]);

            return $this->handleRedirectBack()->with('error_alert', $e->getMessage());
        }
    }

    // ============ STATUS ============

    public function status($idBlast)
    {
        try {
            $blast = Blast_Email::findOrFail($idBlast);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Data Email Blast Tidak Ditemukan!.',
            ], 404);
        }

        return response()->json([
            'id' => $blast->id,
            'summary' => $blast->summary(),

            'recipients' => collect($blast->recipients ?? [])
                ->map(fn ($r) => [
                    'id' => $r['id'] ?? null,
                    'user_id' => $r['user_id'] ?? null,
                    'email' => $r['email'] ?? null,
                    'name' => $r['name'] ?? null,
                    'target' => $r['target'] ?? null,

                    'category' => $r['category'] ?? (
                        ! empty($r['user_id'])
                            ? (($r['target'] ?? '') === 'pribadi'
                                ? 'Internal (Pribadi)'
                                : 'Internal (Institusi)')
                            : 'External'
                    ),

                    'status' => $r['status'] ?? 'pending',
                    'delivery_status' => $r['delivery_status'] ?? 'pending',
                    'attempts' => $r['attempts'] ?? 0,
                    'error_message' => $r['error_message'] ?? null,
                    'sent_at' => $r['sent_at'] ?? null,
                ])
                ->values(),
        ]);
    }

    // ============ VALIDATION ============

    public function validation($request, $id = null)
    {
        $id = $id == null ? ',null' : ','.$id;

        return [[
            'from_key' => ['required', 'string', 'max:50'],
            'from_email' => ['required', 'email', 'max:255'],
            'recipient_type' => ['required', 'in:internal,external,both'],

            'internal_email_type' => ['nullable', 'in:institusi,pribadi,custom'],
            'custom_default' => ['nullable', 'in:institusi,pribadi'],
            'user_email_targets' => ['nullable'],

            'user_ids' => ['nullable', 'array'],
            'user_ids.*' => ['exists:users,id'],

            'external_emails' => ['nullable', 'array'],
            'external_emails.*' => ['email', 'max:255'],

            'has_excel' => ['nullable', 'boolean'],
            'sheet_name' => ['nullable', 'string', 'max:100'],
            'variable_headers' => ['nullable'],
            'variables' => ['nullable'],

            'subject' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string'],

            'attachment_type' => ['required', 'in:none,url,file'],
            'attachment_url' => ['nullable', 'required_if:attachment_type,url', 'url', 'max:2048'],
            'attachment_file' => ['nullable', 'required_if:attachment_type,file', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],

            'action' => ['nullable', 'in:draft,send'],
        ], [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa text.',
            'max' => ':attribute maksimal :max karakter.',
            'email' => ':attribute harus berupa alamat email yang valid.',
            'url' => ':attribute harus berupa URL yang valid.',
            'in' => ':attribute tidak valid.',
            'array' => ':attribute harus berupa array.',
            'boolean' => ':attribute harus bernilai benar/salah.',
            'file' => ':attribute harus berupa file.',
            'mimes' => ':attribute harus berformat: :values.',
            'exists' => ':attribute belum terdaftar atau tidak ditemukan',
            'required_if' => ':attribute wajib diisi.',

            'recipient_type.required' => 'Tipe Penerima wajib dipilih.',
            'recipient_type.in' => 'Tipe Penerima tidak valid.',
            'internal_email_type.in' => 'Jenis email internal tidak valid.',
            'custom_default.in' => 'Default email tujuan tidak valid.',
            'user_ids.*.exists' => 'User internal yang dipilih belum terdaftar atau tidak ditemukan.',
            'external_emails.*.email' => 'Format :attribute tidak valid.',
            'subject.required' => 'Subjek email wajib diisi.',
            'body.required' => 'Isi pesan wajib diisi.',
            'attachment_url.required_if' => 'Link lampiran wajib diisi saat tipe lampiran Link.',
            'attachment_url.url' => 'Link lampiran harus berupa URL yang valid.',
            'attachment_file.required_if' => 'File lampiran wajib diupload saat tipe lampiran File.',
            'attachment_file.max' => 'Ukuran file maksimal 5 MB.',
            'attachment_file.mimes' => 'Format file tidak valid. Gunakan PDF, DOC/DOCX, JPG, atau PNG.',
        ], [
            'from_key' => 'Pengirim',
            'from_email' => 'Email Pengirim',
            'recipient_type' => 'Tipe Penerima',
            'internal_email_type' => 'Jenis Email Internal',
            'custom_default' => 'Default Email Tujuan',
            'user_email_targets' => 'Target Email Per User',
            'user_ids' => 'User Internal',
            'external_emails' => 'Email External',
            'sheet_name' => 'Nama Sheet',
            'variable_headers' => 'Header Variabel',
            'variables' => 'Data Variabel',
            'subject' => 'Subjek Email',
            'body' => 'Isi Pesan',
            'attachment_type' => 'Tipe Lampiran',
            'attachment_url' => 'Link Lampiran',
            'attachment_file' => 'File Lampiran',
        ]];
    }

    protected function validateConditional(array $data): void
    {
        $errors = [];

        $normalizeEmail = static function ($email): string {
            return strtolower(trim((string) $email));
        };

        $normalizeHeader = static function ($header): string {
            return strtolower(preg_replace('/[\s_\-]+/', '', trim((string) $header)));
        };

        $recipientType = $data['recipient_type'] ?? 'internal';

        $selectedEmails = [];

        /*
        |--------------------------------------------------------------------------
        | 1. KUMPULKAN EMAIL INTERNAL
        |--------------------------------------------------------------------------
        */

        if (in_array($recipientType, ['internal', 'both'], true)) {
            $userIds = array_values(array_unique(
                array_map('strval', $data['user_ids'] ?? [])
            ));

            $users = User::whereIn('id', $userIds)->get();

            if (count($userIds) !== $users->count()) {
                $errors['user_ids'] = 'Terdapat pengguna yang tidak ditemukan.';
            }

            $targets = $this->decodeJsonField(
                $data['user_email_targets'] ?? []
            );

            foreach ($users as $user) {
                $emailType = $data['internal_email_type'] ?? 'institusi';

                if ($emailType === 'custom') {
                    $emailType = $targets[(string) $user->id]
                        ?? $data['custom_default']
                        ?? 'institusi';
                }

                if ($emailType === 'institusi') {
                    $email = trim((string) ($user->email_institusi ?? ''));
                } elseif ($emailType === 'pribadi') {
                    $email = trim((string) ($user->email_pribadi ?? ''));
                } else {
                    $errors['user_email_targets'] =
                        'Pilihan email internal tidak valid.';
                    continue;
                }

                if ($email === '') {
                    $errors['user_ids'] =
                        "Email {$emailType} milik {$user->nama_lengkap} belum tersedia.";
                    continue;
                }

                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors['user_ids'] =
                        "Email {$user->nama_lengkap} tidak valid.";
                    continue;
                }

                $normalized = $normalizeEmail($email);

                if (isset($selectedEmails[$normalized])) {
                    $errors['recipients'] =
                        "Email {$email} terpilih lebih dari satu kali.";
                    continue;
                }

                $selectedEmails[$normalized] = $email;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 2. KUMPULKAN EMAIL EXTERNAL
        |--------------------------------------------------------------------------
        */

        if (in_array($recipientType, ['external', 'both'], true)) {
            $seenExternal = [];

            foreach (($data['external_emails'] ?? []) as $email) {
                $email = trim((string) $email);

                if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors['external_emails'] =
                        "Format email external tidak valid: {$email}";
                    continue;
                }

                $normalized = $normalizeEmail($email);

                // Duplikat di dalam external_emails itu sendiri
                if (isset($seenExternal[$normalized])) {
                    $errors['external_emails'] =
                        "Email {$email} duplikat di daftar penerima external.";
                    continue;
                }
                $seenExternal[$normalized] = true;

                // Duplikat dengan internal
                if (isset($selectedEmails[$normalized])) {
                    $errors['external_emails'] =
                        "Email {$email} sudah terdaftar sebagai penerima internal.";
                    continue;
                }

                $selectedEmails[$normalized] = $email;
            }
        }

        if (empty($selectedEmails)) {
            $errors['recipients'] =
                'Pilih minimal satu penerima email.';
        }

        /*
        |--------------------------------------------------------------------------
        | 3. DETEKSI PLACEHOLDER
        |--------------------------------------------------------------------------
        */

        $subject = (string) ($data['subject'] ?? '');
        $body = (string) ($data['body'] ?? '');

        preg_match_all('/\{([a-zA-Z0-9_]+)\}/', $subject . ' ' . $body, $matches);

        $placeholders = array_unique($matches[1] ?? []);

        $variables = $this->decodeJsonField($data['variables'] ?? []);
        $headers = $this->decodeJsonField($data['variable_headers'] ?? []);

        $hasExcel = !empty($variables);

        $action = $data['action'] ?? 'draft';

        if ($action === 'send' && !empty($placeholders) && !$hasExcel) {
            $errors['variables'] =
                'Subject atau isi email menggunakan variabel. Silakan unduh template Excel, lengkapi seluruh data penerima, kemudian unggah kembali sebelum mengirim email.';
        }

        /*
        |--------------------------------------------------------------------------
        | 4. VALIDASI HEADER EXCEL
        |--------------------------------------------------------------------------
        */

        if ($hasExcel) {
            $normalizedHeaders = [];

            foreach ($headers as $header) {
                $normalizedHeaders[] = $normalizeHeader($header);
            }

            if (!in_array('email', $normalizedHeaders, true)) {
                $errors['variable_headers'] =
                    'Kolom email wajib tersedia dalam Excel.';
            }

            if (!in_array('nama', $normalizedHeaders, true)) {
                $errors['variable_headers'] =
                    'Kolom nama wajib tersedia dalam Excel.';
            }

            $emailHeader = null;

            foreach ($headers as $header) {
                if ($normalizeHeader($header) === 'email') {
                    $emailHeader = $header;
                    break;
                }
            }

            if ($emailHeader !== null) {
                $excelEmails = [];

                foreach ($variables as $index => $row) {
                    $email = trim((string) ($row[$emailHeader] ?? ''));

                    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $errors['variables'] =
                            'Email pada baris Excel ke-' . ($index + 2) .
                            ' kosong atau tidak valid.';
                        continue;
                    }

                    $normalized = $normalizeEmail($email);

                    if (isset($excelEmails[$normalized])) {
                        $errors['variables'] =
                            "Email {$email} ditemukan lebih dari satu kali di Excel.";
                        continue;
                    }

                    $excelEmails[$normalized] = $email;
                }

                /*
                 * Pastikan jumlah dan isi email Excel sama persis
                 * dengan daftar penerima.
                 */

                foreach ($selectedEmails as $normalized => $email) {
                    if (!isset($excelEmails[$normalized])) {
                        $errors['variables'] =
                            "Email penerima {$email} belum tersedia di Excel.";
                    }
                }

                foreach ($excelEmails as $normalized => $email) {
                    if (!isset($selectedEmails[$normalized])) {
                        $errors['variables'] =
                            "Email {$email} di Excel bukan penerima yang dipilih.";
                    }
                }
            }

            /*
             * Untuk mode kirim: semua placeholder (kecuali `nama` yang
             * merupakan kolom identitas khusus) wajib punya kolom di Excel.
             */
            if ($action === 'send' && !empty($placeholders) && !empty($normalizedHeaders)) {
                foreach ($placeholders as $placeholder) {
                    $normP = $normalizeHeader($placeholder);

                    if ($normP === 'nama') {
                        continue;
                    }

                    if (!in_array($normP, $normalizedHeaders, true)) {
                        $errors['variables'] =
                            "Variabel {" . $placeholder . "} tidak ditemukan kolomnya di Excel.";
                        break;
                    }
                }
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }
    }

    // ============ INTERNAL: KIRIM ============

    protected function sendAll(Blast_Email $blast): void
    {
        @set_time_limit(0);
        @ignore_user_abort(true);

        $blast->status = 'sending';
        $blast->last_sent_attempt_at = now();
        $blast->save();

        $batchSize = 20;
        $counter = 0;

        foreach ($blast->recipients ?? [] as $rec) {
            if (($rec['status'] ?? 'pending') !== 'pending') {
                continue;
            }

            $this->sendOne($blast, $rec);
            $counter++;

            if ($counter % $batchSize === 0) {
                $blast->saveProgress();
            }
        }

        // Simpan seluruh hasil pengiriman SMTP.
        // Penerima yang berhasil SMTP masih berstatus sending.
        $blast->saveProgress();

        // Tentukan akun Gmail sesuai pengirim.
        $accountName = $blast->from_key === 'MAIL_DOMAIN_2'
            ? 'domain'
            : 'default';

        // Jadwalkan pengecekan bounce 10 detik setelah transaksi selesai.
        $hasRecipientsToCheck = collect($blast->recipients ?? [])
            ->contains(fn ($r) => ($r['status'] ?? null) === 'sending');

        if ($hasRecipientsToCheck) {
            CheckBlastBounces::dispatch(
                (string) $blast->id,
                $accountName
            )
                ->delay(now()->addSeconds(2))
                ->afterCommit();
        }
    }

    protected function sendOne(Blast_Email $blast, array $rec): void
    {
        $id = (int) $rec['id'];

        $blast->patchRecipientInMemory($id, [
            'status' => 'sending',
            'delivery_status' => 'pending',
            'attempts' => ($rec['attempts'] ?? 0) + 1,
        ]);

        try {
            $vars = $rec['variables'] ?? [];

            /*
            |--------------------------------------------------------------------------
            | Pastikan {nama} mengikuti aturan:
            |   - Internal: dari database (tidak boleh ditimpa Excel)
            |   - External: kosong
            |--------------------------------------------------------------------------
            */
            $namaKey = null;
            foreach (array_keys($vars) as $k) {
                $normK = strtolower(preg_replace('/[\s_\-]+/', '', (string) $k));
                if ($normK === 'nama') {
                    $namaKey = $k;
                    break;
                }
            }
            if ($namaKey === null) {
                $namaKey = 'nama';
            }
            if (($rec['category'] ?? '') === 'External') {
                $vars[$namaKey] = '';
            } elseif (!empty($rec['name'])) {
                $vars[$namaKey] = $rec['name'];
            }

            $subject = $this->renderTemplate(
                $blast->subject,
                $vars
            );

            $userBody = $this->renderTemplate(
                $blast->body,
                $vars
            );

            /*
            |--------------------------------------------------------------------------
            | Lampiran berupa URL
            |--------------------------------------------------------------------------
            */

            if (
                $blast->attachment_type === 'url' &&
                ! empty($blast->attachment_url)
            ) {
                $attachmentUrl = trim($blast->attachment_url);

                if (! filter_var($attachmentUrl, FILTER_VALIDATE_URL)) {
                    throw new \RuntimeException(
                        'URL lampiran tidak valid.'
                    );
                }

                $scheme = strtolower(
                    parse_url($attachmentUrl, PHP_URL_SCHEME) ?? ''
                );

                if (! in_array($scheme, ['http', 'https'], true)) {
                    throw new \RuntimeException(
                        'URL lampiran harus menggunakan HTTP atau HTTPS.'
                    );
                }

                $safeUrl = htmlspecialchars(
                    $attachmentUrl,
                    ENT_QUOTES | ENT_SUBSTITUTE,
                    'UTF-8'
                );

                $attachmentSection = '
                <div style="
                    margin-top: 30px;
                    padding: 20px;
                    border-top: 1px solid #e5e7eb;
                    font-family: Arial, sans-serif;
                ">
                    <p style="
                        font-size: 15px;
                        font-weight: bold;
                        color: #333333;
                        margin-bottom: 15px;
                    ">
                        Lampiran:
                    </p>

                    <div style="margin-bottom: 18px;">
                        <a href="'.$safeUrl.'"
                           target="_blank"
                           style="
                               display: inline-block;
                               padding: 12px 24px;
                               background-color: #2563eb;
                               color: #ffffff;
                               text-decoration: none;
                               border-radius: 6px;
                               font-size: 14px;
                               font-weight: bold;
                           ">
                            Lihat / Unduh Lampiran
                        </a>
                    </div>

                    <p style="
                        font-size: 13px;
                        color: #666666;
                        margin-bottom: 6px;
                    ">
                        Atau buka melalui tautan berikut:
                    </p>

                    <p style="
                        font-size: 13px;
                        word-break: break-all;
                    ">
                        <a href="'.$safeUrl.'"
                           target="_blank"
                           style="color: #2563eb;">
                            '.$safeUrl.'
                        </a>
                    </p>
                </div>
            ';

                $userBody .= $attachmentSection;
            }

            $finalBody = $this->wrapWithTemplate($userBody);

            /*
            |--------------------------------------------------------------------------
            | Pemilihan akun pengirim
            |--------------------------------------------------------------------------
            */

            $mailerName = null;
            $fromAddress = $blast->from_email;

            if ($blast->from_key === 'MAIL_DOMAIN_2') {
                $mailerName = 'domain_smtp';
                $fromAddress = env('MAIL_DOMAIN_FROM_ADDRESS');
            }

            $mailer = $mailerName
                ? Mail::mailer($mailerName)
                : Mail::mailer();

            /*
            |--------------------------------------------------------------------------
            | Kirim email melalui SMTP
            |--------------------------------------------------------------------------
            */

            $sentMessage = $mailer->html(
                $finalBody,
                function ($msg) use (
                    $blast,
                    $rec,
                    $subject,
                    $fromAddress
                ) {
                    $msg->from($fromAddress)
                        ->to($rec['email'])
                        ->subject($subject);

                    if (
                        $blast->attachment_type === 'file' &&
                        $blast->attachment_path
                    ) {
                        $disk = Storage::disk('local');

                        if ($disk->exists($blast->attachment_path)) {
                            $msg->attach(
                                $disk->path($blast->attachment_path),
                                [
                                    'as' => $blast->attachment_name,
                                    'mime' => $blast->attachment_mime
                                        ?? $disk->mimeType($blast->attachment_path),
                                ]
                            );
                        }
                    }
                }
            );

            $messageId = $sentMessage
                ?->getSymfonySentMessage()
                ->getMessageId();

            $blast->patchRecipientInMemory($id, [
                'status' => 'sending',
                'delivery_status' => 'pending',
                'message_id' => $messageId,
                'error_message' => null,
                'sent_at' => now()->toIso8601String(),
            ]);

        } catch (\Throwable $e) {
            $blast->patchRecipientInMemory($id, [
                'status' => 'failed',
                'delivery_status' => 'failed',
                'error_message' => mb_substr(
                    $e->getMessage(),
                    0,
                    1000
                ),
            ]);
        }
    }

    /**
     * Render {variable} di template.
     * - Case-insensitive terhadap key variabel
     * - Toleran terhadap separator (spasi/underscore/dash)
     * - Placeholder tidak ditemukan → string kosong (sesuai spec)
     * - Nilai di-escape agar aman
     */
    protected function renderTemplate(string $template, array $vars): string
    {
        // Bangun lookup map ter-normalisasi (lowercase + tanpa separator)
        $lookup = [];
        foreach ($vars as $key => $value) {
            $normKey = strtolower(preg_replace('/[\s_\-]+/', '', (string) $key));
            $lookup[$normKey] = $value;
        }

        return preg_replace_callback('/\{(\w+)\}/', function ($m) use ($lookup) {
            $key = strtolower(preg_replace('/[\s_\-]+/', '', $m[1]));

            if (!array_key_exists($key, $lookup)) {
                return '';
            }

            return e((string) $lookup[$key]);
        }, $template);
    }

    // ============ HELPERS ============

    public function markRecipientBounced(
        int $blastId,
        string $email,
        string $reason = 'Email tujuan tidak ditemukan (bounce).',
        ?string $messageId = null
    ): bool {
        $blast = Blast_Email::find($blastId);

        if (! $blast) {
            return false;
        }

        $recipients = $blast->recipients ?? [];
        $updated = false;

        foreach ($recipients as &$rec) {

            $emailMatch = strcasecmp(
                $rec['email'] ?? '',
                $email
            ) === 0;

            $messageMatch = $messageId
                && ($rec['message_id'] ?? '') === $messageId;

            if (
                ($emailMatch || $messageMatch)
                && ($rec['status'] ?? '') === 'sent'
            ) {
                $rec['status'] = 'failed';
                $rec['delivery_status'] = 'bounced';
                $rec['error_message'] = mb_substr($reason, 0, 1000);

                $updated = true;
            }
        }

        unset($rec);

        if ($updated) {
            $blast->recipients = $recipients;
            $blast->saveProgress();
        }

        return $updated;
    }

    public function bounceWebhook(Request $request)
    {
        $expectedToken = config('services.email_webhook.secret');
        if ($expectedToken && $request->header('X-Webhook-Token') !== $expectedToken) {
            return response()->json(['ok' => false, 'message' => 'Unauthorized'], 401);
        }

        $email = $request->input('recipient');
        $blastId = (int) $request->input('blast_id');
        $reason = $request->input('error', 'Email tujuan tidak ditemukan (bounce).');

        if (! $email || ! $blastId) {
            return response()->json(['ok' => false, 'message' => 'Payload tidak lengkap'], 422);
        }

        $updated = $this->markRecipientBounced($blastId, $email, $reason);

        return response()->json(['ok' => true, 'updated' => $updated]);
    }

    // ============ EDIT RECIPIENT EMAIL ============

    public function editRecipient(Request $request, $idBlast)
    {
        try {
            $blast = Blast_Email::findOrFail($idBlast);
        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Data Email Blast tidak ditemukan.',
            ], 404);
        }

        $recipientId = (int) $request->input('recipient_id');
        $newEmail = trim((string) $request->input('email'));

        if (! $recipientId) {
            return response()->json(['ok' => false, 'message' => 'recipient_id wajib diisi.'], 422);
        }

        if (! filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['ok' => false, 'message' => 'Format email tidak valid.'], 422);
        }

        $recipients = $blast->recipients ?? [];
        $normalizedNew = strtolower($newEmail);

        /*
        |--------------------------------------------------------------------------
        | Cek duplikat email (normalisasi) - kecuali diri sendiri.
        |--------------------------------------------------------------------------
        */
        foreach ($recipients as $r) {
            $rId = (int) ($r['id'] ?? 0);
            if ($rId === $recipientId) {
                continue;
            }
            $rEmail = strtolower(trim((string) ($r['email'] ?? '')));
            if ($rEmail === $normalizedNew) {
                return response()->json([
                    'ok' => false,
                    'message' => "Email {$newEmail} sudah digunakan penerima lain.",
                ], 422);
            }
        }

        $found = false;
        $oldEmail = null;

        foreach ($recipients as &$rec) {
            if ((int) ($rec['id'] ?? 0) === $recipientId) {
                $oldEmail = $rec['email'] ?? null;
                $rec['email'] = $newEmail;
                $rec['status'] = 'pending';
                $rec['delivery_status'] = 'pending';
                $rec['error_message'] = null;
                $rec['attempts'] = 0;
                $rec['message_id'] = null;
                $rec['sent_at'] = null;
                $found = true;
                break;
            }
        }
        unset($rec);

        if (! $found) {
            return response()->json(['ok' => false, 'message' => 'Penerima tidak ditemukan.'], 404);
        }

        $blast->recipients = $recipients;
        $blast->saveProgress();

        $this->MakeLog('User Mengedit Email Penerima '.$this->aksi, [
            'blast_id' => $blast->id,
            'recipient_id' => $recipientId,
            'old_email' => $oldEmail,
            'new_email' => $newEmail,
        ]);

        return response()->json([
            'ok' => true,
            'email' => $newEmail,
            'recipient_id' => $recipientId,
        ]);
    }

    // ============ RESEND SINGLE RECIPIENT ============

    public function resendSingle(Request $request, $idBlast)
    {
        try {
            $blast = Blast_Email::findOrFail($idBlast);
        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Data Email Blast tidak ditemukan.',
            ], 404);
        }

        $recipientId = (int) $request->input('recipient_id');
        if (! $recipientId) {
            return response()->json(['ok' => false, 'message' => 'recipient_id wajib diisi.'], 422);
        }

        $recipients = $blast->recipients ?? [];
        $rec = null;
        foreach ($recipients as $r) {
            if ((int) ($r['id'] ?? 0) === $recipientId) {
                $rec = $r;
                break;
            }
        }

        if (! $rec) {
            return response()->json(['ok' => false, 'message' => 'Penerima tidak ditemukan.'], 404);
        }

        if (($rec['status'] ?? '') !== 'pending') {
            return response()->json([
                'ok' => false,
                'message' => 'Penerima tidak dalam status pending. Edit email terlebih dahulu.',
            ], 422);
        }

        DB::beginTransaction();
        try {
            $blast->status = 'sending';
            $blast->last_sent_attempt_at = now();
            $blast->save();

            // Kirim satu penerima saja - variabel yang sudah tersimpan di $rec['variables'].
            $this->sendOne($blast, $rec);

            $blast->saveProgress();

            $accountName = $blast->from_key === 'MAIL_DOMAIN_2'
                ? 'domain'
                : 'default';

            CheckBlastBounces::dispatch(
                (string) $blast->id,
                $accountName
            )
                ->delay(now()->addSeconds(2))
                ->afterCommit();

            DB::commit();

            $this->MakeLog('User Mengirim Ulang Penerima '.$this->aksi, [
                'blast_id' => $blast->id,
                'recipient_id' => $recipientId,
                'email' => $rec['email'],
            ]);

            return response()->json([
                'ok' => true,
                'email' => $rec['email'],
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            $this->MakeLog('User Gagal Mengirim Ulang Penerima '.$this->aksi, [
                'blast_id' => $blast->id,
                'alasan' => $e->getMessage(),
            ]);

            return response()->json([
                'ok' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    protected function formatAttachment(Blast_Email $b): array
    {
        return match ($b->attachment_type) {
            'url' => ['type' => 'url',  'url' => $b->attachment_url],
            'file' => ['type' => 'file', 'name' => $b->attachment_name],
            default => ['type' => 'none'],
        };
    }

    protected function fallbackTemplate(): string
    {
        return '<div style="font-family:Arial,sans-serif;padding:20px;font-size:15px;color:#2d3748;line-height:1.7;">'
             .'{{BODY}}'
             .'<hr style="border:none;border-top:1px solid #e2e8f0;margin:24px 0;">'
             .'<p style="font-size:12px;color:#64748b;">Pesan ini dikirim otomatis. Mohon tidak membalas.</p>'
             .'</div>';
    }
}

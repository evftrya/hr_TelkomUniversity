<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Blast_Email;
use Webklex\IMAP\Facades\Client;
use Throwable;

class CheckEmailBounces extends Command
{
    protected $signature = 'app:check-email-bounces
                            {account? : default atau domain}
                            {--blast= : ID Email Blast yang diperiksa}';

    protected $description = 'Memeriksa dan mencocokkan email bounce';

    public function handle(): int
    {
        $accountArgument = $this->argument('account');
        $blastId = $this->option('blast');

        if (
            $accountArgument !== null &&
            !in_array($accountArgument, ['default', 'domain'], true)
        ) {
            $this->error('Nama akun IMAP tidak valid.');
            return self::FAILURE;
        }

        // Jika dipanggil oleh Job, hanya satu akun yang diperiksa.
        // Jika dijalankan manual tanpa argumen, periksa kedua akun.
        $accounts = $accountArgument
            ? [$accountArgument]
            : ['default', 'domain'];

        $bounceSenders = [
            'mailer-daemon@googlemail.com',
            'mailer-daemon@google.com',
        ];

        foreach ($accounts as $accountName) {
            $this->newLine();
            $this->info("Memeriksa akun Gmail: {$accountName}");

            $client = null;

            try {
                $client = Client::account($accountName);
                $client->connect();

                $folder = $client->getFolder('INBOX');

                foreach ($bounceSenders as $bounceSender) {
                    $this->line("Mencari bounce dari: {$bounceSender}");

                    $messages = $folder->messages()
                        ->from($bounceSender)
                        ->subject('Delivery Status Notification')
                        ->unseen()
                        ->leaveUnread()
                        ->limit(50)
                        ->get();

                    $this->line(
                        'Notifikasi ditemukan: ' . $messages->count()
                    );

                    foreach ($messages as $message) {
                        try {
                            $header = $message->getHeader();
                            $rawHeader = $header
                                ? ($header->raw ?? '')
                                : '';

                            $inReplyTo = $this->getHeaderValue(
                                $rawHeader,
                                'In-Reply-To'
                            );

                            $failedRecipients = $this->getHeaderValue(
                                $rawHeader,
                                'X-Failed-Recipients'
                            );

                            $body = $message->getTextBody();

                            if (empty($body)) {
                                $body = strip_tags(
                                    $message->getHTMLBody() ?? ''
                                );
                            }

                            if (
                                empty($body) &&
                                method_exists($message, 'parseBody')
                            ) {
                                $message->parseBody();
                                $body = $message->getTextBody();

                                if (empty($body)) {
                                    $body = strip_tags(
                                        $message->getHTMLBody() ?? ''
                                    );
                                }
                            }

                            $messageIds = $this->extractMessageIds(
                                $inReplyTo
                            );

                            $emails = $this->extractEmails(
                                $failedRecipients
                            );

                            if (empty($messageIds) || empty($emails)) {
                                $this->warn(
                                    'Header pencocokan bounce tidak lengkap. Email dilewati.'
                                );

                                // Jangan tandai Seen agar bisa diperiksa ulang.
                                continue;
                            }

                            $reason = $this->classifyBounceReason($body);
                            $updatedCount = 0;

                            foreach ($messageIds as $originalMessageId) {
                                $query = Blast_Email::query();

                                if ($blastId) {
                                    $query->where('id', $blastId);
                                }

                                $blasts = $query
                                    ->whereRaw(
                                        "JSON_SEARCH(
                                            recipients,
                                            'one',
                                            ?,
                                            NULL,
                                            '$[*].message_id'
                                        ) IS NOT NULL",
                                        [$originalMessageId]
                                    )
                                    ->get();

                                foreach ($blasts as $blast) {
                                    foreach (
                                        $blast->recipients ?? [] as $recipient
                                    ) {
                                        $storedMessageId =
                                            $this->normalizeMessageId(
                                                $recipient['message_id'] ?? null
                                            );

                                        $recipientEmail = strtolower(
                                            trim($recipient['email'] ?? '')
                                        );

                                        $recipientId = $recipient['id'] ?? null;

                                        if (
                                            $storedMessageId !== $originalMessageId ||
                                            !in_array($recipientEmail, $emails, true) ||
                                            !$recipientId
                                        ) {
                                            continue;
                                        }

                                        if (
                                            ($recipient['delivery_status'] ?? null)
                                            === 'bounced'
                                        ) {
                                            continue;
                                        }

                                        // SMTP sudah berhasil, status masih sending.
                                        // Tetap menerima status sent untuk kompatibilitas
                                        // dengan pengiriman lama.
                                        if (
                                            !in_array(
                                                $recipient['status'] ?? '',
                                                ['sending', 'sent'],
                                                true
                                            )
                                        ) {
                                            continue;
                                        }

                                        $blast->patchRecipientInMemory(
                                            (int) $recipientId,
                                            [
                                                'status' => 'failed',
                                                'delivery_status' => 'bounced',
                                                'error_message' => $reason,
                                            ]
                                        );

                                        $blast->saveProgress();

                                        $updatedCount++;

                                        $this->warn(
                                            "BOUNCE TERKONFIRMASI: {$recipientEmail}"
                                        );

                                        $this->line("Alasan: {$reason}");
                                        $this->line("Blast ID: {$blast->id}");
                                    }
                                }
                            }

                            if ($updatedCount > 0) {
                                $this->info(
                                    "Berhasil memperbarui {$updatedCount} penerima."
                                );
                            } else {
                                $this->comment(
                                    'Tidak ditemukan penerima yang cocok atau sudah diproses.'
                                );
                            }

                            if ($updatedCount > 0 || !$blastId) {
                                $message->setFlag('Seen');
                            }

                        } catch (Throwable $e) {
                            $this->error(
                                'Gagal memproses email bounce: ' .
                                $e->getMessage()
                            );
                        }
                    }
                }

            } catch (Throwable $e) {
                $this->error(
                    "Gagal memeriksa akun {$accountName}: " .
                    $e->getMessage()
                );

            } finally {
                if ($client) {
                    try {
                        $client->disconnect();
                    } catch (Throwable $e) {
                        // Abaikan error disconnect.
                    }
                }

                gc_collect_cycles();
            }
        }

        /*
         * Setelah pemeriksaan selesai, semua penerima yang masih
         * berstatus sending pada blast ini dianggap lolos pemeriksaan
         * bounce saat ini.
         *
         * Penerima yang sudah bounced tidak akan disentuh.
         */
        if ($blastId) {
            $blast = Blast_Email::find($blastId);

            if ($blast) {
                $recipients = $blast->recipients ?? [];
                $verifiedCount = 0;

                foreach ($recipients as &$recipient) {
                    if (($recipient['status'] ?? null) !== 'sending') {
                        continue;
                    }

                    $recipient['status'] = 'sent';
                    $recipient['delivery_status'] = 'checked';
                    $recipient['error_message'] = null;

                    $verifiedCount++;
                }

                unset($recipient);

                $blast->recipients = $recipients;
                $blast->saveProgress();

                $this->info(
                    "Pemeriksaan selesai. {$verifiedCount} penerima lolos pemeriksaan bounce."
                );
            }
        }

        $this->newLine();
        $this->info('Pemeriksaan bounce selesai.');

        return self::SUCCESS;
    }

    private function getHeaderValue(
        $rawHeader,
        string $headerName
    ): string {
        if (!is_string($rawHeader) || $rawHeader === '') {
            return '';
        }

        $pattern = '/^' . preg_quote($headerName, '/') .
            ':\\s*(.+(?:\\r?\\n[ \\t].+)*)/im';

        if (!preg_match($pattern, $rawHeader, $matches)) {
            return '';
        }

        return trim(
            preg_replace('/\\r?\\n[ \\t]+/', ' ', $matches[1])
        );
    }

    private function extractMessageIds(string $value): array
    {
        if ($value === '') {
            return [];
        }

        preg_match_all('/<([^>]+)>/', $value, $matches);

        $ids = $matches[1] ?? [];

        if (empty($ids)) {
            $ids = preg_split('/[\\s,]+/', trim($value));
        }

        return array_values(array_unique(array_filter(
            array_map(
                fn ($id) => $this->normalizeMessageId($id),
                $ids
            )
        )));
    }

    private function extractEmails(string $value): array
    {
        if ($value === '') {
            return [];
        }

        preg_match_all(
            '/[a-zA-Z0-9._%+\\-]+@[a-zA-Z0-9.\\-]+\\.[a-zA-Z]{2,}/',
            $value,
            $matches
        );

        return array_values(array_unique(array_map(
            fn ($email) => strtolower(trim($email)),
            $matches[0] ?? []
        )));
    }

    private function normalizeMessageId(?string $messageId): string
    {
        if (!$messageId) {
            return '';
        }

        return strtolower(
            trim(trim($messageId), " \\t\\n\\r\\0\\x0B<>")
        );
    }

    private function classifyBounceReason(string $body): string
    {
        $body = strtolower($body);

        if (
            preg_match('/\\b5\\.1\\.1\\b/', $body) ||
            str_contains($body, 'user unknown') ||
            str_contains($body, 'mailbox not found') ||
            str_contains($body, 'address not found') ||
            str_contains($body, 'does not exist') ||
            str_contains($body, 'no such user')
        ) {
            return 'Email tidak ditemukan';
        }

        if (
            preg_match('/\\b5\\.2\\.2\\b/', $body) ||
            str_contains($body, 'mailbox full') ||
            str_contains($body, 'quota exceeded') ||
            str_contains($body, 'over quota')
        ) {
            return 'Kotak masuk penerima penuh';
        }

        if (
            preg_match('/\\b4\\.\\d+\\.\\d+\\b/', $body) ||
            str_contains($body, 'temporarily unavailable') ||
            str_contains($body, 'temporary failure') ||
            str_contains($body, 'try again later') ||
            str_contains($body, 'temporarily rejected')
        ) {
            return 'Pengiriman ditolak sementara';
        }

        if (
            preg_match('/\\b5\\.7\\.\\d+\\b/', $body) ||
            str_contains($body, 'message rejected') ||
            str_contains($body, 'policy reasons')
        ) {
            return 'Email ditolak oleh server penerima';
        }

        return 'Email gagal dikirim';
    }
}
<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Throwable;

class CheckBlastBounces implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(
        public string $blastId,
        public string $accountName
    ) {
    }

    public function handle(): void
    {
        Log::info('Memulai pemeriksaan bounce Email Blast', [
            'blast_id' => $this->blastId,
            'account' => $this->accountName,
        ]);

        $exitCode = Artisan::call('app:check-email-bounces', [
            'account' => $this->accountName,
            '--blast' => $this->blastId,
        ]);

        $output = Artisan::output();

        Log::info('Hasil pemeriksaan bounce Email Blast', [
            'blast_id' => $this->blastId,
            'account' => $this->accountName,
            'exit_code' => $exitCode,
            'output' => $output,
        ]);

        if ($exitCode !== 0) {
            throw new \RuntimeException(
                'Pemeriksaan bounce gagal: ' . $output
            );
        }
    }

    public function failed(?Throwable $exception): void
    {
        Log::error('Job pemeriksaan bounce gagal', [
            'blast_id' => $this->blastId,
            'account' => $this->accountName,
            'error' => $exception?->getMessage(),
        ]);
    }
}
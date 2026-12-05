<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blast_emails', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // ===== PENGIRIM =====
            $table->string('from_key', 50)->default('default');
            $table->string('from_email');

            // ===== PENERIMA =====
            $table->enum('recipient_type', ['internal', 'external', 'both'])->nullable();
            $table->json('user_ids')->nullable();
            $table->json('external_emails')->nullable();
            // $table->enum('internal_email_type', ['institusi', 'pribadi', 'both'])->nullable();
            $table->enum('internal_email_type', ['institusi', 'pribadi', 'custom'])->default('institusi')->nullable();
            $table->enum('custom_default', ['institusi', 'pribadi'])->default('institusi')->nullable();
            $table->json('user_email_targets')->nullable();  // { "1001": "institusi", "1002": "pribadi" }

            // ===== DATA VARIABEL =====
            $table->boolean('has_excel')->default(false);
            $table->string('sheet_name', 100)->nullable();
            $table->json('variable_headers')->nullable();
            $table->json('variables')->nullable();

            // ===== KONTEN =====
            $table->string('subject', 180)->nullable();
            $table->longText('body')->nullable();  // HTML email

            // ===== LAMPIRAN =====
            $table->enum('attachment_type', ['none', 'url', 'file'])->default('none');
            $table->string('attachment_url', 2048)->nullable();
            $table->string('attachment_path', 500)->nullable();
            $table->string('attachment_name')->nullable();
            $table->unsignedInteger('attachment_size')->nullable();
            $table->string('attachment_mime', 100)->nullable();

            // ===== TRACKING =====
            $table->json('recipients')->nullable();
            $table->enum('status', ['draft', 'queued', 'sending', 'sent', 'partial', 'failed'])
                ->default('draft');
            $table->unsignedInteger('total_recipients')->default(0);
            $table->unsignedInteger('sent_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);

            // ===== META =====
            $table->foreignUuid('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('last_sent_attempt_at')->nullable();

            $table->index('status');
            $table->index('created_at');
            $table->index('recipient_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blast_emails');
    }
};

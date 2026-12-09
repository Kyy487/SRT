<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('letter_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('family_member_id')->nullable()->constrained('family_members')->nullOnDelete();
            $table->enum('letter_type', ['domisili', 'ktp_kk', 'skck', 'usaha', 'kematian']);
            $table->text('purpose_description');
            $table->string('attachment_path');
            $table->enum('status', ['menunggu_verifikasi', 'diproses', 'selesai', 'ditolak'])
                ->default('menunggu_verifikasi');
            $table->string('letter_number', 50)->nullable()->unique();
            $table->string('qr_token', 64)->nullable()->unique();
            $table->string('generated_pdf_path')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_requests');
    }
};

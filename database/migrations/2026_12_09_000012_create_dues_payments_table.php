<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dues_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dues_bill_id')->constrained('dues_bills')->cascadeOnDelete();
            $table->unsignedInteger('paid_amount');
            $table->date('paid_at');
            $table->string('proof_path');
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index(['dues_bill_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dues_payments');
    }
};

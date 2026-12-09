<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dues_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('family_id')->constrained('families')->cascadeOnDelete();
            $table->enum('type', ['sampah', 'kas']);
            $table->enum('frequency', ['mingguan', 'bulanan']);
            $table->date('period_start');
            $table->date('period_end');
            $table->unsignedInteger('amount');
            $table->unsignedInteger('paid_amount')->default(0);
            $table->date('due_date');
            $table->enum('status', ['belum_bayar', 'sebagian', 'lunas'])->default('belum_bayar');
            $table->timestamps();

            $table->unique(['family_id', 'type', 'frequency', 'period_start'], 'dues_bills_unique_period');
            $table->index('status');
            $table->index(['type', 'frequency']);
            $table->index('period_start');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dues_bills');
    }
};

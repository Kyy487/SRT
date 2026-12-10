<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('family_id')->constrained('families')->cascadeOnDelete();
            $table->foreignId('reported_by')->constrained('users')->cascadeOnDelete();
            $table->string('guest_name', 150);
            $table->string('guest_phone', 20);
            $table->unsignedTinyInteger('guest_count')->default(1);
            $table->string('guest_address', 255);
            $table->string('purpose', 150);
            $table->dateTime('visit_at');
            $table->dateTime('leave_at')->nullable();
            $table->string('vehicle_plate', 15)->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['dilaporkan', 'selesai', 'dibatalkan'])->default('dilaporkan');
            $table->timestamps();

            $table->index('family_id');
            $table->index('reported_by');
            $table->index('status');
            $table->index('visit_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_reports');
    }
};

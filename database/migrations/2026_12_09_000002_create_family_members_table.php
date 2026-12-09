<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('family_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('family_id')->constrained('families')->cascadeOnDelete();
            $table->string('nik', 16)->unique();
            $table->string('full_name', 150);
            $table->enum('gender', ['L', 'P']);
            $table->date('birth_date');
            $table->enum('relationship', ['kepala_keluarga', 'istri', 'anak', 'famili_lain']);
            $table->string('occupation', 100)->nullable();
            $table->boolean('is_alive')->default(true);
            $table->timestamps();

            $table->index('birth_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('family_members');
    }
};

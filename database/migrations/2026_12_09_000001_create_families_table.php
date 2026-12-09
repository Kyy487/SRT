<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('families', function (Blueprint $table) {
            $table->id();
            $table->string('no_kk', 16)->unique();
            $table->string('head_of_family_name', 150);
            $table->string('address_block', 100);
            $table->enum('occupancy_status', ['tetap', 'kontrak', 'kos'])->default('tetap');
            $table->boolean('is_bansos_recipient')->default(false);
            $table->timestamps();

            $table->index('occupancy_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('families');
    }
};

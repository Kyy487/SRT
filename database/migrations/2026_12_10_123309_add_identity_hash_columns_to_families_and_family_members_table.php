<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('families', function (Blueprint $table) {
            $table->string('no_kk_hash', 64)->nullable()->after('no_kk');
            $table->text('no_kk_encrypted')->nullable()->after('no_kk_hash');
            $table->char('no_kk_last4', 4)->nullable()->after('no_kk_encrypted');
            $table->unique('no_kk_hash', 'families_no_kk_hash_unique');
        });

        Schema::table('family_members', function (Blueprint $table) {
            $table->string('nik_hash', 64)->nullable()->after('nik');
            $table->text('nik_encrypted')->nullable()->after('nik_hash');
            $table->char('nik_last4', 4)->nullable()->after('nik_encrypted');
            $table->unique('nik_hash', 'family_members_nik_hash_unique');
        });
    }

    public function down(): void
    {
        Schema::table('family_members', function (Blueprint $table) {
            $table->dropUnique('family_members_nik_hash_unique');
            $table->dropColumn(['nik_hash', 'nik_encrypted', 'nik_last4']);
        });

        Schema::table('families', function (Blueprint $table) {
            $table->dropUnique('families_no_kk_hash_unique');
            $table->dropColumn(['no_kk_hash', 'no_kk_encrypted', 'no_kk_last4']);
        });
    }
};

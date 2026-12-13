<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('letter_requests', function (Blueprint $table) {
            $table->index(['user_id', 'created_at'], 'letter_requests_user_created_idx');
            $table->index(['status', 'created_at'], 'letter_requests_status_created_idx');
        });

        Schema::table('data_update_requests', function (Blueprint $table) {
            $table->index(['requested_by', 'change_type', 'created_at'], 'dur_requested_type_created_idx');
            $table->index(['change_type', 'status', 'created_at'], 'dur_type_status_created_idx');
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->index(['family_id', 'created_at'], 'complaints_family_created_idx');
            $table->index(['status', 'created_at'], 'complaints_status_created_idx');
            $table->index(['category', 'created_at'], 'complaints_category_created_idx');
        });

        Schema::table('guest_reports', function (Blueprint $table) {
            $table->index(['family_id', 'visit_at'], 'guest_reports_family_visit_idx');
            $table->index(['status', 'visit_at'], 'guest_reports_status_visit_idx');
        });

        Schema::table('dues_bills', function (Blueprint $table) {
            $table->index(['family_id', 'period_start', 'type'], 'dues_bills_family_period_type_idx');
            $table->index(['period_start', 'family_id'], 'dues_bills_period_family_idx');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index(['action', 'created_at'], 'activity_logs_action_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('letter_requests', function (Blueprint $table) {
            $table->dropIndex('letter_requests_user_created_idx');
            $table->dropIndex('letter_requests_status_created_idx');
        });

        Schema::table('data_update_requests', function (Blueprint $table) {
            $table->dropIndex('dur_requested_type_created_idx');
            $table->dropIndex('dur_type_status_created_idx');
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->dropIndex('complaints_family_created_idx');
            $table->dropIndex('complaints_status_created_idx');
            $table->dropIndex('complaints_category_created_idx');
        });

        Schema::table('guest_reports', function (Blueprint $table) {
            $table->dropIndex('guest_reports_family_visit_idx');
            $table->dropIndex('guest_reports_status_visit_idx');
        });

        Schema::table('dues_bills', function (Blueprint $table) {
            $table->dropIndex('dues_bills_family_period_type_idx');
            $table->dropIndex('dues_bills_period_family_idx');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex('activity_logs_action_created_idx');
        });
    }
};

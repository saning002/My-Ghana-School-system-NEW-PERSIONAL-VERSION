<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::connection('pgsql')->hasTable('tenants')) {
            Schema::connection('pgsql')->table('tenants', function (Blueprint $table) {
                if (!Schema::connection('pgsql')->hasColumn('tenants', 'sms_sender_id')) {
                    $table->string('sms_sender_id', 20)->nullable()->after('custom_domain');
                }
                if (!Schema::connection('pgsql')->hasColumn('tenants', 'report_card_template')) {
                    $table->string('report_card_template', 50)->nullable()->after('sms_sender_id');
                }
                if (!Schema::connection('pgsql')->hasColumn('tenants', 'custom_report_card_html')) {
                    $table->longText('custom_report_card_html')->nullable()->after('report_card_template');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::connection('pgsql')->hasTable('tenants')) {
            Schema::connection('pgsql')->table('tenants', function (Blueprint $table) {
                foreach (['sms_sender_id', 'report_card_template', 'custom_report_card_html'] as $col) {
                    if (Schema::connection('pgsql')->hasColumn('tenants', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};

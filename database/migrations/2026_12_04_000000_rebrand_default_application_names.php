<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('global_settings')->update(['global_app_name' => 'Vertscend CRM']);
        DB::table('companies')->where('app_name', 'Worksuite')->update(['app_name' => 'Vertscend CRM']);
        DB::table('smtp_settings')->where('mail_from_name', 'Worksuite')->update(['mail_from_name' => 'Vertscend CRM']);
    }

    public function down(): void
    {
        // Keep the new brand; reverting could overwrite application names customized after this migration.
    }
};

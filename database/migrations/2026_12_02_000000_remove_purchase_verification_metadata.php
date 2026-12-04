<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columnsByTable = [
            'companies' => [
                'purchase_code',
                'license_type',
                'supported_until',
                'system_update',
                'show_review_modal',
            ],
            'global_settings' => [
                'purchase_code',
                'license_type',
                'supported_until',
                'last_license_verified_at',
                'purchased_on',
                'system_update',
                'show_review_modal',
            ],
            'purchase_settings' => [
                'purchase_code',
            ],
            'purchase_management_settings' => [
                'purchase_code',
                'license_type',
                'supported_until',
                'purchased_on',
                'notify_update',
            ],
        ];

        foreach ($columnsByTable as $tableName => $columns) {
            $this->dropColumnsIfPresent($tableName, $columns);
        }
    }

    public function down(): void
    {
        // Removed verification metadata cannot be restored without a database backup.
    }

    private function dropColumnsIfPresent(string $tableName, array $columns): void
    {
        if (!Schema::hasTable($tableName)) {
            return;
        }

        $columns = array_values(array_filter(
            $columns,
            fn (string $column): bool => Schema::hasColumn($tableName, $column)
        ));

        if ($columns) {
            Schema::table($tableName, function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};

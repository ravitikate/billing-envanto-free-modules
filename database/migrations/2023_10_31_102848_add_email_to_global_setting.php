<?php

use App\Models\Company;
use App\Models\GlobalSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::whenTableDoesntHaveColumn('global_settings', 'email', function (Blueprint $table) {
            $table->string('email')->nullable();
        });

        if (isVertscend()) {
            $firstCompany = Company::first();

            if ($firstCompany) {
                $globalSetting = GlobalSetting::first();
                $globalSetting->email = $firstCompany->company_email;
                $globalSetting->saveQuietly();
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::whenTableHasColumn('global_settings', 'email', function (Blueprint $table) {
            $table->dropColumn('email');
        });
    }

};

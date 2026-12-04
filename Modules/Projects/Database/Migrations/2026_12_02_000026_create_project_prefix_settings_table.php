<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('project_prefix_settings')) {
            return;
        }

        Schema::create('project_prefix_settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('company_id')->nullable();
            $table->string('project_prefix', 10)->default('PO');
            $table->string('project_number_separator', 10)->default('#');
            $table->integer('project_number_digit')->default(3);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

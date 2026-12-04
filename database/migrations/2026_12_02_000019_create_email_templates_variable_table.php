<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('email_templates_variable')) {
            return;
        }

        Schema::create('email_templates_variable', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->bigInteger('email_templates_id')->nullable();
            $table->string('variable_name', 100)->nullable();
            $table->text('variable_meaning')->nullable();
            $table->integer('status')->default(1);
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

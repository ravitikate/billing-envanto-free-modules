<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('budgets')) {
            return;
        }

        Schema::create('budgets', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('budget_number', 191)->nullable();
            $table->date('valid_till');
            $table->unsignedBigInteger('currency_id');
            $table->unsignedBigInteger('project_id');
            $table->text('budget_description')->nullable();
            $table->decimal('sub_total', 10, 2);
            $table->decimal('discount_value', 10, 2)->nullable();
            $table->string('discount_type', 191)->nullable();
            $table->decimal('total', 10, 2);
            $table->string('calculate_tax', 191)->default('after_discount');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

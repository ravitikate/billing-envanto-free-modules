<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('purchase_bills_delay')) {
            return;
        }

        Schema::create('purchase_bills_delay', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->string('bill_id')->nullable();
            $table->string('user_id')->nullable();
            $table->text('bill_date');
            $table->text('delay_date');
            $table->string('delay_days')->nullable();
            $table->text('created_at');
            $table->text('updated_at');
            $table->index(['bill_id', 'user_id'], 'wdbi_bill_id_user_id_960663b8cea3');
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

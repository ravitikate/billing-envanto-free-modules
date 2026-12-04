<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('purchase_bills_files')) {
            return;
        }

        Schema::create('purchase_bills_files', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->integer('bill_id')->nullable();
            $table->string('custom_title')->nullable();
            $table->string('original_name')->nullable();
            $table->string('stored_name')->nullable();
            $table->integer('status')->default(1);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

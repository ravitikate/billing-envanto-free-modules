<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('approval_bills_by')) {
            return;
        }

        Schema::create('approval_bills_by', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->integer('bill_id')->nullable();
            $table->integer('approval_status')->nullable();
            $table->text('message')->nullable();
            $table->integer('status')->default(1);
            $table->integer('actual_status')->nullable();
            $table->string('uploaded_file_name')->nullable();
            $table->string('file_original_name')->nullable();
            $table->string('created_at', 50)->nullable();
            $table->string('updated_at', 50)->nullable();
            $table->index(['bill_id', 'approval_status'], 'wdbi_bill_id_approval_status_da28c6c59057');
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

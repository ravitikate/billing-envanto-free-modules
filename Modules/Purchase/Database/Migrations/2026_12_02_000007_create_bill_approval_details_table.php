<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bill_approval_details')) {
            return;
        }

        Schema::create('bill_approval_details', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->string('user_id', 10)->nullable();
            $table->string('bill_item_id', 50)->nullable();
            $table->text('uploaded_file_name')->nullable();
            $table->text('file_original_name')->nullable();
            $table->string('document_name')->nullable();
            $table->text('message')->nullable();
            $table->integer('approval_status')->nullable();
            $table->timestamp('created_at')->useCurrent()->useCurrentOnUpdate();
            $table->integer('status')->default(1);
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

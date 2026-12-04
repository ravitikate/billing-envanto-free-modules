<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('approval_items_by')) {
            return;
        }

        Schema::create('approval_items_by', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->bigInteger('user_id');
            $table->bigInteger('bill_item_id');
            $table->integer('department_id')->nullable();
            $table->bigInteger('approve_status_id');
            $table->text('message');
            $table->integer('status')->default(1);
            $table->text('uploaded_file_name')->nullable();
            $table->text('file_original_name')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

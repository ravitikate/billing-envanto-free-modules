<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bill_chatting')) {
            return;
        }

        Schema::create('bill_chatting', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->integer('bill_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->text('message')->nullable();
            $table->enum('vendor_status', ['read', 'unread', ''])->default('unread');
            $table->enum('employee_status', ['read', 'unread', ''])->default('unread');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
            $table->integer('status')->default(1);
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

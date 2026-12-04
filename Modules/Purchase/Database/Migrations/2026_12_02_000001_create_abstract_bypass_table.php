<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('abstract_bypass')) {
            return;
        }

        Schema::create('abstract_bypass', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->double('bill_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('priority_id')->nullable();
            $table->integer('previous_user_id')->nullable();
            $table->text('message')->nullable();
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

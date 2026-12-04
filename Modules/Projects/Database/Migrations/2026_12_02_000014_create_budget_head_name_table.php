<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('budget_head_name')) {
            return;
        }

        Schema::create('budget_head_name', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->string('wbs');
            $table->integer('budget_head_id')->nullable();
            $table->string('name');
            $table->enum('type', ['build', 'dev', 'tech', '']);
            $table->integer('status')->default(1);
            $table->enum('val', ['1', '2', ''])->default('1');
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

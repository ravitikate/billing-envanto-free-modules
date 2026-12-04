<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('budget_update_activity')) {
            return;
        }

        Schema::create('budget_update_activity', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->string('user_id', 10);
            $table->string('budget_id', 10);
            $table->string('action', 80);
            $table->text('comment')->nullable();
            $table->string('updated_at', 50);
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

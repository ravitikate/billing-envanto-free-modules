<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('approval_status')) {
            return;
        }

        Schema::create('approval_status', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->string('status_name', 100)->nullable();
            $table->integer('status')->default(1);
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

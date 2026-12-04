<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('po_wo_status')) {
            return;
        }

        Schema::create('po_wo_status', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->integer('user_id')->nullable();
            $table->string('po_wo_id', 10)->nullable();
            $table->text('remark')->nullable();
            $table->enum('status', ['true', 'false', ''])->nullable();
            $table->string('updated_at', 50)->nullable();
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

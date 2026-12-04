<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('instant_debit_history')) {
            return;
        }

        Schema::create('instant_debit_history', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->integer('instant_debit_id')->nullable();
            $table->integer('bill_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('project_id')->nullable();
            $table->integer('subproject_id')->nullable();
            $table->integer('vendor_id')->nullable();
            $table->integer('po_id')->nullable();
            $table->double('instantdebitamount')->nullable();
            $table->text('file')->nullable();
            $table->text('message')->nullable();
            $table->integer('status')->default(1);
            $table->integer('bill_status')->default(1);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

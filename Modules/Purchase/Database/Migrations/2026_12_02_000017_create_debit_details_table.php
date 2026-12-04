<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('debit_details')) {
            return;
        }

        Schema::create('debit_details', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->integer('bill_id')->nullable();
            $table->double('debit_user_id')->nullable();
            $table->double('safety')->nullable();
            $table->double('quality')->nullable();
            $table->double('housekeeping')->nullable();
            $table->double('poor_performance')->nullable();
            $table->double('hold_bill')->nullable();
            $table->double('advance_recovery')->nullable();
            $table->double('steel')->nullable();
            $table->double('cement')->nullable();
            $table->double('electricity')->nullable();
            $table->double('other_debit')->nullable();
            $table->text('stage_description')->nullable();
            $table->text('bill_description')->nullable();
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

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('budget_head_details')) {
            return;
        }

        Schema::create('budget_head_details', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('budget_head_id');
            $table->string('wbs');
            $table->string('budget_head');
            $table->decimal('budget_cost', 30, 3);
            $table->enum('val', ['1', '2', ''])->default('1');
            $table->integer('status')->default(1);
            $table->integer('action')->default(3);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->index('budget_head_id', 'budget_head_id');
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

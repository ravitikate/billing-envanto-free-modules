<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('budget_head')) {
            return;
        }

        Schema::create('budget_head', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('project_id');
            $table->unsignedInteger('sub_project_id');
            $table->decimal('total_cost', 30, 2);
            $table->integer('status')->default(2);
            $table->integer('validate')->default(2);
            $table->integer('action')->default(2);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->index('project_id', 'project_id');
            $table->index('sub_project_id', 'sub_project_id');
            $table->foreign('project_id', 'budget_head_ibfk_1')->references('id')->on('projects');
            $table->foreign('sub_project_id', 'budget_head_ibfk_2')->references('id')->on('tasks');
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

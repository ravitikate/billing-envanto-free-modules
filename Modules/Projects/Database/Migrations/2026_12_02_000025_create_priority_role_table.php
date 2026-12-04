<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('priority_role')) {
            return;
        }

        Schema::create('priority_role', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->bigInteger('user_id')->nullable();
            $table->bigInteger('priority_id')->nullable();
            $table->bigInteger('department_id')->nullable();
            $table->bigInteger('project_id')->nullable();
            $table->string('approval_time', 100)->nullable();
            $table->string('approval_unit', 100)->nullable();
            $table->integer('status')->default(1);
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
            $table->index(['project_id', 'priority_id'], 'wdbi_project_id_priority_id_14d556ea3a83');
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

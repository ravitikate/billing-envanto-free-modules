<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('email_templates')) {
            return;
        }

        Schema::create('email_templates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('template_key', 120)->nullable();
            $table->string('name', 191);
            $table->string('subject', 191);
            $table->text('template')->nullable();
            $table->boolean('mail_status')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

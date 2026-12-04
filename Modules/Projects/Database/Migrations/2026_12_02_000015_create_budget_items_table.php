<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('budget_items')) {
            return;
        }

        Schema::create('budget_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('budget_id');
            $table->unsignedBigInteger('product_category_id');
            $table->string('item_name', 191);
            $table->integer('quantity');
            $table->string('tax')->nullable();
            $table->decimal('cost_per_item', 10, 2);
            $table->decimal('amount', 10, 2);
            $table->text('description')->nullable();
            $table->string('invoice_item_image_url', 191)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

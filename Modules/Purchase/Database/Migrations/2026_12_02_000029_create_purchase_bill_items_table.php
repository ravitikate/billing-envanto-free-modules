<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('purchase_bill_items')) {
            return;
        }

        Schema::create('purchase_bill_items', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('purchase_order_id')->nullable();
            $table->integer('purchase_bills_id')->nullable();
            $table->string('budget_head_id', 10)->nullable();
            $table->integer('item_id')->nullable();
            $table->unsignedInteger('company_id')->nullable();
            $table->integer('department_id')->nullable();
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->unsignedInteger('product_id')->nullable();
            $table->string('wbs', 50)->nullable();
            $table->integer('budget_head')->nullable();
            $table->string('item_name', 256)->nullable();
            $table->text('item_summary')->nullable();
            $table->enum('type', ['item', 'discount', 'tax', 'bill_item'])->default('item');
            $table->double('quantity', 16, 2)->default(0);
            $table->double('unit_price', 16, 2)->default(0);
            $table->string('unit', 15)->nullable();
            $table->string('taxes_percent', 100)->nullable();
            $table->string('tax_ids', 100)->nullable();
            $table->string('tax_amount', 20)->nullable();
            $table->double('amount', 16, 2)->default(0);
            $table->string('retention_amount', 10)->nullable();
            $table->string('retention_cost', 10)->nullable();
            $table->string('hsn_sac_code', 30)->nullable();
            $table->text('bill_item_file')->nullable();
            $table->timestamps();
            $table->index('company_id', 'purchase_items_company_id_foreign');
            $table->index('unit_id', 'purchase_items_unit_id_foreign');
            $table->index('product_id', 'purchase_items_product_id_foreign');
        });
    }

    public function down(): void
    {
        // This migration may skip a pre-existing table, so it cannot safely remove one.
    }
};

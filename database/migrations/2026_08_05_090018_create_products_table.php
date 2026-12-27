<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

        $table->foreignId('category_id')
              ->constrained()
              ->cascadeOnUpdate()
              ->restrictOnDelete();

        $table->foreignId('supplier_id')
              ->constrained()
              ->cascadeOnUpdate()
              ->restrictOnDelete();

        $table->string('product_code',30)->unique();

        $table->string('product_name');

        $table->string('unit',20);

        $table->integer('minimum_stock');

        $table->integer('safety_stock');

        $table->integer('lead_time');

        $table->decimal('avg_daily_sales',10,2);

        $table->decimal('selling_price',12,2);

        $table->decimal('purchase_price',12,2);

        $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

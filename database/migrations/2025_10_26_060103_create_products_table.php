<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_id')->unique()->comment('Unique identifier: SNK001, DRK023, etc.');
            $table->string('product_name')->comment('Name of the item');
            $table->string('weight_or_volume')->nullable()->comment('Weight or volume: 180g, 200ml, etc.');
            $table->string('lot_number')->comment('Batch/LOT identifier');
            $table->date('expiry_date')->comment('Expiration date YYYY-MM-DD');
            $table->integer('quantity')->default(0)->comment('Units available in stock');
            $table->string('sku')->nullable()->index()->comment('Barcode/SKU for scanning integration');
            $table->enum('status', ['vigente', 'proximo_vencer', 'critico', 'vencido'])->default('vigente');
            $table->timestamps();

            // Indexes for better query performance
            $table->index('expiry_date');
            $table->index('status');
            $table->index(['expiry_date', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}

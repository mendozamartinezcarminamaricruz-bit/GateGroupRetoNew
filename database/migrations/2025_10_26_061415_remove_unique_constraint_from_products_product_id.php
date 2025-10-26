<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveUniqueConstraintFromProductsProductId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop the unique constraint on product_id
            $table->dropUnique(['product_id']);

            // Add regular index instead
            $table->index('product_id');

            // Add unique constraint on product_id + lot_number combination
            $table->unique(['product_id', 'lot_number'], 'product_lot_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            // Remove composite unique constraint
            $table->dropUnique('product_lot_unique');

            // Remove index on product_id
            $table->dropIndex(['product_id']);

            // Re-add unique constraint on product_id
            $table->unique('product_id');
        });
    }
}

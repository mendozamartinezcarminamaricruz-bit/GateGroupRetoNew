<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConsumptionHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('consumption_history', function (Blueprint $table) {
            $table->id();
            $table->string('flight_id')->index()->comment('Flight identifier: AM109, etc.');
            $table->string('origin')->index()->comment('Airport code: DOH, JFK, etc.');
            $table->date('date')->index()->comment('Flight date');
            $table->enum('flight_type', ['short-haul', 'medium-haul', 'long-haul'])->index();
            $table->enum('service_type', ['Economy', 'Business', 'First Class', 'Retail'])->index();
            $table->integer('passenger_count')->comment('Number of passengers');
            $table->string('product_id')->index()->comment('Product identifier');
            $table->string('product_name')->comment('Name of the product');
            $table->integer('standard_specification_qty')->comment('Quantity specified in manifest');
            $table->integer('quantity_returned')->comment('Quantity returned unused');
            $table->integer('quantity_consumed')->comment('Actual quantity consumed');
            $table->decimal('unit_cost', 8, 2)->comment('Cost per unit');
            $table->text('crew_feedback')->nullable()->comment('Feedback from crew');
            $table->timestamps();

            // Composite indexes for faster queries
            $table->index(['flight_id', 'date']);
            $table->index(['product_id', 'flight_type']);
            $table->index(['origin', 'flight_type']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('consumption_history');
    }
}

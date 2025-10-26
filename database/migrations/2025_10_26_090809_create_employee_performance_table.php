<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeePerformanceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_performance', function (Blueprint $table) {
            $table->id();
            $table->string('record_id')->unique()->comment('PKG001, PKG002, etc.');
            $table->string('employee_id')->index()->comment('EMP001, EMP002, etc.');
            $table->string('flight_number')->index()->comment('LX721, etc.');
            $table->string('spec_id')->comment('SPEC_A01, SPEC_B01, etc.');
            $table->timestamp('start_time')->nullable()->comment('Start time of packing');
            $table->timestamp('end_time')->nullable()->comment('End time of packing');
            $table->integer('duration_seconds')->comment('Duration in seconds');
            $table->string('accuracy_score')->comment('Pass, Minor Error, Rework Required');
            $table->integer('items_packed')->comment('Number of items packed');
            $table->enum('rework_flag', ['Yes', 'No'])->default('No');
            $table->text('supervisor_notes')->nullable();
            $table->timestamps();

            // Indexes for analytics
            $table->index(['employee_id', 'accuracy_score']);
            $table->index('start_time');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employee_performance');
    }
}

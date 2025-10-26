<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrolleyManifestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trolley_manifests', function (Blueprint $table) {
            $table->id();
            $table->string('flight_number');
            $table->json('required_items');
            $table->json('packed_items')->nullable();
            $table->string('status')->default('pending');

            // Métricas de eficiencia (Employee Efficiency)
            $table->integer('total_scans')->default(0);
            $table->integer('correct_scans')->default(0);
            $table->integer('error_scans')->default(0);
            $table->json('scanned_skus')->nullable();
            $table->timestamp('start_time')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trolley_manifests');
    }
}

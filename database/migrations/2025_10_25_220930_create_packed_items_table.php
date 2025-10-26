<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePackedItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('packed_items', function (Blueprint $table) {
            $table->id();
            $table->string('sku');
            $table->date('fecha_caducidad')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamp('fecha_registro')->useCurrent();
            $table->string('descripcion')->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('packed_items');
    }
}

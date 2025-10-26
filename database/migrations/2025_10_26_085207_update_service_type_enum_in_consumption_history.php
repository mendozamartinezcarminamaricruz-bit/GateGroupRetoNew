<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateServiceTypeEnumInConsumptionHistory extends Migration
{
    public function up()
    {
        // Change service_type from ENUM to VARCHAR to support all values including "Pick & Pack"
        DB::statement("ALTER TABLE consumption_history MODIFY service_type VARCHAR(50)");
    }

    public function down()
    {
        // Revert back to ENUM
        DB::statement("ALTER TABLE consumption_history MODIFY service_type ENUM('Economy', 'Business', 'First Class', 'Retail')");
    }
}

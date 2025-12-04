<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tblvehicles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('VehiclesTitle', 150)->nullable();
            $table->integer('VehiclesBrand')->nullable();
            $table->longText('VehiclesOverview')->nullable();
            $table->float('PricePerDay')->nullable();
            $table->string('FuelType', 100)->nullable();
            $table->integer('ModelYear')->nullable();
            $table->integer('SeatingCapacity')->nullable();
            $table->string('Vimage1', 120)->nullable();
            $table->string('Vimage2', 120)->nullable();
            $table->string('Vimage3', 120)->nullable();
            $table->string('Vimage4', 120)->nullable();
            $table->string('Vimage5', 120)->nullable();
            $table->integer('AirConditioner')->nullable();
            $table->integer('PowerDoorLocks')->nullable();
            $table->integer('AntiLockBrakingSystem')->nullable();
            $table->integer('BrakeAssist')->nullable();
            $table->integer('PowerSteering')->nullable();
            $table->integer('DriverAirbag')->nullable();
            $table->integer('PassengerAirbag')->nullable();
            $table->integer('PowerWindows')->nullable();
            $table->integer('CDPlayer')->nullable();
            $table->integer('CentralLocking')->nullable();
            $table->integer('CrashSensor')->nullable();
            $table->integer('LeatherSeats')->nullable();
            $table->timestamp('RegDate')->useCurrent();
            $table->timestamp('UpdationDate')->nullable()->useCurrentOnUpdate();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tblvehicles');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tblbooking', function (Blueprint $table) {
            $table->increments('id');
            $table->string('userEmail', 100)->nullable();
            $table->integer('VehicleId')->nullable();
            $table->string('FromDate', 20)->nullable();
            $table->string('ToDate', 20)->nullable();
            $table->string('message', 255)->nullable();
            $table->integer('Status')->nullable();
            $table->timestamp('PostingDate')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tblbooking');
    }
};
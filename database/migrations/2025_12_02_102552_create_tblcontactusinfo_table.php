<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tblcontactusinfo', function (Blueprint $table) {
            $table->increments('id');
            $table->text('Address')->nullable();
            $table->string('EmailId', 255)->nullable();
            $table->char('ContactNo', 11)->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tblcontactusinfo');
    }
};
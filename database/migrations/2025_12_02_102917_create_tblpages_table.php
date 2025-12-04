<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tblpages', function (Blueprint $table) {
            $table->increments('id');
            $table->string('PageName', 255)->nullable();
            $table->string('type', 255)->default('');
            $table->longText('detail');
        });
    }

    public function down()
    {
        Schema::dropIfExists('tblpages');
    }
};
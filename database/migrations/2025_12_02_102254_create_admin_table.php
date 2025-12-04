<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('admin', function (Blueprint $table) {
            $table->increments('id');
            $table->string('UserName', 100);
            $table->string('Password', 100);
            $table->timestamp('updationDate')->default('0000-00-00 00:00:00')->useCurrentOnUpdate();
        });
    }

    public function down()
    {
        Schema::dropIfExists('admin');
    }
};
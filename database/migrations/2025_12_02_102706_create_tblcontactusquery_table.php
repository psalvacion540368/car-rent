<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tblcontactusquery', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 100)->nullable();
            $table->string('EmailId', 120)->nullable();
            $table->char('ContactNumber', 11)->nullable();
            $table->longText('Message')->nullable();
            $table->timestamp('PostingDate')->useCurrent();
            $table->integer('status')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tblcontactusquery');
    }
};
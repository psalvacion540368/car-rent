<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tblusers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('FullName', 120)->nullable();
            $table->string('EmailId', 100)->nullable();
            $table->string('Password', 100)->nullable();
            $table->char('ContactNo', 11)->nullable();
            $table->string('dob', 100)->nullable();
            $table->string('Address', 255)->nullable();
            $table->string('City', 100)->nullable();
            $table->string('Country', 100)->nullable();
            $table->timestamp('RegDate')->nullable()->useCurrent();
            $table->timestamp('UpdationDate')->nullable()->useCurrentOnUpdate();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tblusers');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tbltestimonial', function (Blueprint $table) {
            $table->increments('id');
            $table->string('UserEmail', 100);
            $table->mediumText('Testimonial');
            $table->timestamp('PostingDate')->useCurrent();
            $table->integer('status')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tbltestimonial');
    }
};
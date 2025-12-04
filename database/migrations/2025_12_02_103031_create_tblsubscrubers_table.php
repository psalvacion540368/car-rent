<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tblsubscribers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('SubscriberEmail', 120)->nullable();
            $table->timestamp('PostingDate')->nullable()->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tblsubscribers');
    }
};
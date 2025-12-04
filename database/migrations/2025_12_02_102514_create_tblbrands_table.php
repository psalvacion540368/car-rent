<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tblbrands', function (Blueprint $table) {
            $table->increments('id');
            $table->string('BrandName', 120);
            $table->timestamp('CreationDate')->nullable()->useCurrent();
            $table->timestamp('UpdationDate')->nullable()->useCurrentOnUpdate();
        });
    }

    public function down()
    {
        Schema::dropIfExists('tblbrands');
    }
};
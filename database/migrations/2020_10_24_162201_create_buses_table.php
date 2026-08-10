<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buses', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code')->default(null)->nullable();
            $table->string('name')->default(null)->nullable();
            $table->string('category')->default(null)->nullable();
            $table->string('license')->default(null)->nullable();
            $table->string('plate_number')->default(null)->nullable();
            $table->string('seats')->default(null)->nullable();
            $table->float('price')->default(null)->nullable();
            $table->boolean('status')->default(null)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('buses');
    }
}

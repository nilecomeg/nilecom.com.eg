<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTripsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code')->default(null)->nullable();
            $table->string('category')->default(null)->nullable();
            $table->boolean('status')->default(null)->nullable();
            $table->string('date')->default(null)->nullable();
            $table->string('time')->default(null)->nullable();
            $table->float('price')->default(null)->nullable();
            $table->integer('persons')->default(null)->nullable();
            $table->integer('pets')->default(null)->nullable();
            $table->integer('bus1_id')->unsigned()->default(null)->nullable();
            $table->foreign('bus1_id')->references('id')->on('buses')->onDelete('cascade');
            $table->integer('bus2_id')->unsigned()->default(null)->nullable();
            $table->foreign('bus2_id')->references('id')->on('buses')->onDelete('cascade');
            $table->integer('city1_id')->unsigned()->default(null)->nullable();
            $table->foreign('city1_id')->references('id')->on('cities')->onDelete('cascade');
            $table->integer('city2_id')->unsigned()->default(null)->nullable();
            $table->foreign('city2_id')->references('id')->on('cities')->onDelete('cascade');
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
        Schema::dropIfExists('trips');
    }
}

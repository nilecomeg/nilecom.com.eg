<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStationsTranslationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stations_translation', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('station_id')->unsigned()->default(null)->nullable();
            $table->string('name')->default(null)->nullable();
            $table->text('description')->default(null)->nullable();
            $table->string('locale')->index();
            $table->unique(['station_id', 'locale']);
            $table->foreign('station_id')->references('id')->on('stations')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stations_translation');
    }
}

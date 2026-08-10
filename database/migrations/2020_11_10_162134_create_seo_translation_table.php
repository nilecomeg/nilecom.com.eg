<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSeoTranslationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seo_translation', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('seo_id')->unsigned()->default(null)->nullable();
            $table->string('title')->default(null)->nullable();
            $table->text('description')->default(null)->nullable();
            $table->string('locale')->index();
            $table->unique(['seo_id', 'locale']);
            $table->foreign('seo_id')->references('id')->on('seo')->onDelete('cascade');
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
        Schema::dropIfExists('seo_translation');
    }
}

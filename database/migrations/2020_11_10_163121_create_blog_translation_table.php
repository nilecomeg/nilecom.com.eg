<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBlogTranslationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('blog_translation', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('blog_id')->unsigned()->default(null)->nullable();
            $table->string('name')->default(null)->nullable();
            $table->string('header')->default(null)->nullable();
            $table->text('description')->default(null)->nullable();
            $table->string('locale')->index();
            $table->unique(['blog_id', 'locale']);
            $table->foreign('blog_id')->references('id')->on('blog')->onDelete('cascade');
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
        Schema::dropIfExists('blog_translation');
    }
}

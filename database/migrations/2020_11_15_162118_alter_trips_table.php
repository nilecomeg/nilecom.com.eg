<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTripsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->integer('driver1')->unsigned()->default(null)->nullable()->after('status');
            $table->integer('driver2')->unsigned()->default(null)->nullable()->after('status');
            $table->foreign('driver1')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('driver2')->references('id')->on('users')->onDelete('cascade');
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

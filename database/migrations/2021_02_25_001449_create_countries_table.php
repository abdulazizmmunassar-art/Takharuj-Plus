<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCountriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */



    public function up()
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code', 5)->unique();
            $table->string('name_ar', 100)->nullable()->default(null);
            $table->string('name_en', 100)->nullable()->default(null);
            $table->string('iso3', 10)->nullable()->default(null);
             $table->string('tel', 10)->default(null);
             $table->string('latitude', 24)->nullable()->default(null);
            $table->string('longitude',24)->nullable()->default(null);
            $table->text('image')->nullable()->default(null);
            $table->unsignedTinyInteger('status')->default(0);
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
        Schema::dropIfExists('countries');
    }
}

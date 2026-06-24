<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('country_id')->unsigned()->default(0);
            $table->string('name_ar', 100)->nullable()->default(null);
            $table->string('name_en', 100)->nullable()->default(null);
             $table->string('latitude', 24)->nullable()->default(null);
            $table->string('longitude', 24)->nullable()->default(null);
            $table->text('image')->nullable()->default(null);
            $table->unsignedTinyInteger('status')->default(0);
             $table->foreign('country_id')
                ->references('id')
                ->on('countries')
                ->onDelete('cascade');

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
        Schema::dropIfExists('cities');
    }
}

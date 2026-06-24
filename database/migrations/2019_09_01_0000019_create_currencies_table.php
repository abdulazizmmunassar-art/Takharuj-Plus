<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCurrenciesTable extends Migration
{
    public function up()
    {
        Schema::create('currencies', function (Blueprint $table)
        {
            $table->increments('id');
            $table->string('name', 100)->nullable()->default('USD');
            $table->char('symbol', 50)->default('$');
              $table->integer('sequence')->nullable()->default(0);
            $table->string('code', 100)->nullable()->default('101');
            $table->decimal('exchange_rate',10,5)->default(0.00000);
            $table->string('logo', 100)->nullable();
            $table->enum('default', ['1','0']);
             $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('currencies');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('account_id')->nullable()->default(0);
            $table->string('email')->unique();
            $table->string('photo')->nullable();
            $table->string('mobile')->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->text('about_me')->nullable();
            $table->enum('device_type',array('android','ios','web'))->default('web');
              $table->enum('mobile_active', ['Yes','No'])->default('No');
             $table->integer('permissions_id')->nullable();
                $table->enum('status',['pending','accepted','blocked'])->default('pending');
            $table->boolean('email_verified')->default(false);
            $table->boolean('mobile_verified')->default(false);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->text('activation_token')->nullable();
             $table->char('api_token', 60)->unique()->nullable()->default(null);


            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}

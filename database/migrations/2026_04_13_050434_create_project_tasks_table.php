<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectTasksTable extends Migration
{
    public function up()
    {
        Schema::create('project_tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('created_by');
            $table->string('title');
            $table->text('details')->nullable();
            $table->date('due_date')->nullable();
            $table->time('due_time')->nullable();
            $table->tinyInteger('status')->default(0); // 0 جديدة - 1 تمت - 2 لم تتم
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('project_tasks');
    }
}
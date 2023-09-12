<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('place_works', function (Blueprint $table) {
            $table->id();
            $table->string('job_title', 255)->nullable();
            $table->boolean('tanker')->default(false);
            $table->string('teplohod', 255)->nullable();
            $table->string('GWT', 255)->nullable();
            $table->string('KBT', 255)->nullable();
            $table->string('begin_work', 255)->nullable();
            $table->string('end_work', 255)->nullable();
            $table->string('name_company')->nullable();
            $table->bigInteger('worker_id')->nullable(false);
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
        Schema::dropIfExists('place_works');
    }
};

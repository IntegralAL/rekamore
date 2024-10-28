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
        Schema::create('worker_autolift_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('worker_id');
            $table->foreign('worker_id')->references('id')->on('workers')->onDelete('cascade');
            $table->boolean('autolift_site')->default(true);
            $table->integer('times_per_day')->index()->default(1);
            $table->integer('days_repeat')->default(1);
            $table->string('time_send_first')->index();
            $table->string('time_send_second')->index()->nullable();
            $table->string('time_send_third')->index()->nullable();
            $table->boolean('is_enabled')->default(true);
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
        Schema::dropIfExists('worker_autolift_options');
    }
};

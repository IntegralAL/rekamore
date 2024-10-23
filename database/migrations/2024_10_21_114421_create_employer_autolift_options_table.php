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
        Schema::create('employer_autolift_options', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employer_id');
            $table->foreign('employer_id')->references('id')->on('employers')->onDelete('cascade');
            $table->integer('times_per_day')->index()->default(1);
            $table->integer('days_repeat')->default(1);
            $table->string('time_send_first')->index();
            $table->string('time_send_second')->index()->nullable();
            $table->string('time_send_third')->index()->nullable();
            $table->string('time_send_tg')->index()->nullable();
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
        Schema::dropIfExists('employer_autolift_options');
    }
};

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
        Schema::create('response_works', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('worker_id')->nullable(false);
            $table->integer('stars')->nullable(true);
            $table->string('message', 255)->default('Без комментариев');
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
        Schema::dropIfExists('response_works');
    }
};

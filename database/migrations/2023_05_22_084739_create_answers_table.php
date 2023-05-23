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
        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('employer_id')->nullable(false);
            $table->integer('plus')->default(0);
            $table->integer('minus')->default(0);
            $table->integer('rate')->nullable(true);
            $table->string('title', 255)->nullable(true);
            $table->string('text', 255)->nullable(true);
            $table->boolean('is_moderate')->default(false);
            $table->bigInteger('user_id')->nullable(false);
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
        Schema::dropIfExists('answers');
    }
};

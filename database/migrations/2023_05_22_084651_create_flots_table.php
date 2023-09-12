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
        Schema::create('flots', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->nullable(true);
            $table->text('text')->nullable(true);
            $table->string('image', 255)->nullable(true);
            $table->bigInteger('employer_id')->nullable(false);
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
        Schema::dropIfExists('flots');
    }
};

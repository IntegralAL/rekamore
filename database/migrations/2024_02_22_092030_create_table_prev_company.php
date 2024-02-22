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
        Schema::create('prev_company', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('worker_id')->nullable(false);
            $table->string('name_company', 255)->nullable(true);
            $table->string('direct', 255)->nullable(true);
            $table->string('telephone', 255)->nullable(false);
            $table->string('telephone2', 255)->nullable(false);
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
        Schema::dropIfExists('prev_company');
    }
};

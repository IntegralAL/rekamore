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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->nullable(true);
            $table->string('address', 255)->nullable(true);
            $table->string('fio_director', 255)->nullable(true);
            $table->string('email', 255)->nullable(true);
            $table->string('telephone', 255)->nullable(true);
            $table->string('site', 255)->nullable(true);
            $table->string('telegram', 255)->nullable(true);
            $table->string('vkontact', 255)->nullable(true);
            $table->string('logo', 255)->nullable(true);
            $table->string('image', 255)->nullable(true);
            $table->string('map', 255)->nullable(true);
            $table->text('text')->nullable(true);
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
        Schema::dropIfExists('companies');
    }
};

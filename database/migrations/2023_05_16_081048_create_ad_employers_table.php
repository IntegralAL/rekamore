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
        Schema::create('ad_employers', function (Blueprint $table) {
            $table->id();
            $table->biginteger('employer_id')->nullable(false);
            $table->integer('category_id')->default(1);
            $table->string('telephone', 50)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('salary', 255)->nullable();
            $table->text('text')->nullable();
            $table->string('city', 255)->nullable();
            $table->integer('sort')->default(1);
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
        Schema::dropIfExists('ad_employers');
    }
};

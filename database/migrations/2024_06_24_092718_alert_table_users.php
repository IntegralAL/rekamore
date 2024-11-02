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
      /*  Schema::table('users', function (Blueprint $table) {
            $table->smallInteger('is_lookin')->tinyInteger('is_lookin')->default(0)->change();
            $table->smallInteger('is_message')->tinyInteger('is_message')->default(0)->change();
            $table->smallInteger('is_public')->tinyInteger('is_public')->default(0)->change();
            $table->smallInteger('is_manager')->tinyInteger('is_manager')->default(0)->change();
        });
      */
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};

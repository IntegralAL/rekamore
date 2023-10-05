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
        Schema::table('ad_employers', function (Blueprint $table) {
            $table->boolean('sroch_vacancy')->default(0);
            $table->boolean('favorite_vacancy')->default(0);
            $table->string('status', 255)->default('Не задан');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ad_employers', function (Blueprint $table) {
            $table->dropColumn('sroch_vacancy');
            $table->dropColumn('favorite_vacancy');
            $table->dropColumn('status');
        });
    }
};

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
            $table->boolean('autolift_site')->default(false);
            $table->boolean('autosend_tg')->default(false);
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
            $table->dropColumn('autolift_site');
            $table->dropColumn('autosend_tg');
        });
    }
};

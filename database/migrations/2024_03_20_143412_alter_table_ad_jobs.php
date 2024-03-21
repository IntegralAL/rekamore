<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up()
    {
        Schema::table('ad_jobs', function (Blueprint $table) {
            $table->string('position_ship')->nullable(false);
        });
    }

    public function down()
    {
        Schema::table('ad_jobs', function (Blueprint $table) {
            $table->dropColumn('position_ship');
        });
    }
};

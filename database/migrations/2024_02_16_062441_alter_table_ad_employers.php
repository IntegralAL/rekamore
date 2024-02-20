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
        Schema::table('ad_jobs', function (Blueprint $table) {
            $table->string('flot', 255)->nullable(true);
            $table->string('region', 255)->nullable(true);
            $table->integer('sytki')->default(0);
            $table->string('start', '255')->nullable(true);
            $table->text('description')->nullable(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ad_jops', function (Blueprint $table) {
            $table->dropColumn('flot');
            $table->dropColumn('region');
            $table->dropColumn('sytki');
            $table->dropColumn('start');
            $table->dropColumn('description');
        });
    }
};

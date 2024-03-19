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
        Schema::table('flots', function (Blueprint $table) {
            $table->string('DWT', 255)->nullable(true);
            $table->string('POWER_GD', 255)->nullable(true);
            $table->string('IMO', 255)->nullable(true);
            $table->string('DW', 255)->nullable(true);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('flots', function (Blueprint $table) {
            $table->dropColumn('DWT');
            $table->dropColumn('POWER_GD');
            $table->dropColumn('IMO');
            $table->dropColumn('DW');
        });
    }
};

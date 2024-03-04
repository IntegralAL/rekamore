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
            $table->integer('min_salary')->default(0);
            $table->integer('max_salary')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ad_jobs', function (Blueprint $table) {
            $table->dropColumn('min_salary');
            $table->dropColumn('max_salary');
        });
    }
};

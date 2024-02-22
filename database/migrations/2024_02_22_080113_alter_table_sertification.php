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
        Schema::table('sertifications', function (Blueprint $table) {
            $table->string('name', 255)->nullable(false);
            $table->string('education', 255)->nullable(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sertifications', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->dropColumn('education');
        });
    }
};

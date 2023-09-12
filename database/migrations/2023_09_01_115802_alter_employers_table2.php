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
        Schema::table('employers', function (Blueprint $table) {
            $table->string('coord', 255)->nullable();
            $table->boolean('is_remove')->default(false);
            $table->boolean('status_hidden')->default(false);
            $table->boolean('oficial_status')->default(false);
            $table->boolean('social_is')->default(false);
            $table->boolean('sending_is')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employers', function (Blueprint $table) {
            $table->dropColumn('coord');
            $table->dropColumn('is_remove');
            $table->dropColumn('status_hidden');
            $table->dropColumn('oficial_status');
            $table->dropColumn('social_is');
            $table->dropColumn('sending_is');
        });
    }
};

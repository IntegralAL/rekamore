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
      /*  Schema::table('like_worker', function (Blueprint $table) {
            $table->renameColumn('ip_address', 'user_id');
        });
        Schema::table('like_vacancy', function (Blueprint $table) {
            $table->renameColumn('ip_address', 'user_id');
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
//        Schema::table('id_in_likes_tables', function (Blueprint $table) {
//            //
//        });
    }
};

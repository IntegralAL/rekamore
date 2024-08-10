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
        Schema::table('messages', function (Blueprint $table) {
            $table->integer('chat_id_from')->nullable(true)->after('to_user_id');
            $table->integer('chat_id_to')->nullable(true)->after('chat_id_from');
            $table->integer('reply_message_id')->nullable(true);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn('chat_id_from');
            $table->dropColumn('chat_id_to');
            $table->dropColumn('reply_message_id');
        });
    }
};

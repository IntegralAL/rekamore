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
        Schema::table('dop_info', function (Blueprint $table) {

            $table->unsignedBigInteger('infoblok_id')->nullable();
            //внешний ключ, ссылается на поле id таблицы infobloks
            $table->foreign('infoblok_id', 'key_infoblok_id')
                ->references('id')
                ->on('infobloks')
                ->onDelete('cascade');

            $table->unsignedBigInteger('worker_id')->nullable();
            //внешний ключ, ссылается на поле id таблицы workers
            $table->foreign('worker_id', 'key_worker_id')
                ->references('id')
                ->on('workers')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dop_info', function (Blueprint $table) {
            $table->dropIndex(['key_infoblok_id']);
            $table->dropIndex(['key_worker_id']);
        });
    }
};

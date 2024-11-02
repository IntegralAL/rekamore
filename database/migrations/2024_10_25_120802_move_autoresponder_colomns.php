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
            $table->dropColumn('autoresponder');
            $table->dropColumn('autoresponder_message');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('autoresponder')->default(false);
            $table->text('autoresponder_message')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};

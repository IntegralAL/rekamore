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
        Schema::table('ad_employers', function (Blueprint $table) {
            $table->text('description')->nullable(true);
            $table->text('contacts_emails')->nullable(true);
            $table->text('contacts_telephones')->nullable(true);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ad_employers', function (Blueprint $table) {
            $table->dropColumn('description');
            $table->dropColumn('contacts_emails');
            $table->dropColumn('contacts_telephones');
        });
    }
};

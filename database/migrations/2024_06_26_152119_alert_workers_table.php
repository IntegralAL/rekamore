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
        Schema::table('workers', function (Blueprint $table) {
            $table->string('salary_expectations', 255)->nullable();
            $table->string('english_level', 255)->nullable();
            $table->string('ready_boart_date', 255)->nullable();
            $table->string('boart_type_preference', 255)->nullable();
            $table->string('visa_available', 255)->nullable();
            $table->string('tanker_documents_available', 255)->nullable();
            $table->string('confirmation_work_for_vvp', 255)->nullable();
            $table->string('military_id_available', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('workers', function (Blueprint $table) {
            $table->dropColumn('salary_expectations');
            $table->dropColumn('english_level');
            $table->dropColumn('ready_boart_date');
            $table->dropColumn('boart_type_preference');
            $table->dropColumn('visa_available');
            $table->dropColumn('tanker_documents_available');
            $table->dropColumn('confirmation_work_for_vvp');
            $table->dropColumn('military_id_available');
        });
    }
};

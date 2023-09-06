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
            $table->unsignedBigInteger('ad_employer_id')->nullable();
            //внешний ключ, ссылается на поле id таблицы ad_employers
            $table->foreign('ad_employer_id', 'key_ad_employer_id')
                ->references('id')
                ->on('ad_employers')
                ->onDelete('cascade');

            $table->unsignedBigInteger('job_title_id')->nullable();
            //внешний ключ, ссылается на поле id таблицы job_titles
            $table->foreign('job_title_id', 'key_job_title_id')
                ->references('id')
                ->on('job_titles')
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
        Schema::table('ad_jobs', function (Blueprint $table) {
            $table->dropIndex(['key_ad_employer_id']);
            $table->dropIndex(['key_job_title_id']);
            $table->dropColumn('job_title_id');
            $table->dropColumn('ad_employer_id');
        });
    }
};

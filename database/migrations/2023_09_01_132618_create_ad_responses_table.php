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
        Schema::create('ad_responses', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('message_id')->nullable(false);
            $table->bigInteger('ad_employer_id')->nullable(false);
            $table->bigInteger('job_title_id')->nullable(false);
            $table->boolean('flag')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ad_responses');
    }
};

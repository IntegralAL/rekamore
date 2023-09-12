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
        Schema::create('ad_jobs', function (Blueprint $table) {
            $table->id();
<<<<<<< HEAD
            $table->bigInteger('ad_employer_id')->nullable(false);
            $table->bigInteger('job_title_id')->nullable(false);
=======
>>>>>>> 5b2dcf44bcbc4104982dafd29e39da7190924e3b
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
        Schema::dropIfExists('ad_jobs');
    }
};

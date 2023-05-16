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
        Schema::create('workers', function (Blueprint $table) {
            $table->id();
            $table->biginteger('user_id')->nullable(false);
            $table->integer('status_work')->default(1);
            $table->integer('position_work')->default(1);
            $table->string('telephone', 50)->nullable();
            $table->string('telephone2', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->integer('persent_anketa')->default(10);
            $table->string('photo', 255)->nullable();
            $table->boolean('email_data')->default(false);
            $table->integer('status_profile')->default(1);
            $table->integer('old_year')->nullable();
            $table->string('experience', 100)->defalut('да');
            $table->string('en_is', 100)->defalut('да');
            $table->string('interpassport', 100)->defalut('да');
            $table->string('mk', 100)->defalut('да');
            $table->string('vvp', 100)->defalut('да');
            $table->string('vlm', 100)->defalut('да');
            $table->string('reka_diplom', 100)->defalut('да');
            $table->string('more_diplom', 100)->defalut('да');
            $table->string('mpss', 100)->defalut('да');
            $table->string('tanker', 100)->defalut('да');
            $table->string('gmssb',100)->defalut('да');
            $table->string('resume', 255)->nullable();
            $table->integer('sort')->defalut(1);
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
        Schema::dropIfExists('workers');
    }
};

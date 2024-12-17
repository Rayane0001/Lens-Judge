<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToChallengesTable extends Migration
{
    public function up()
    {
        Schema::table('challenges', function (Blueprint $table) {
            $table->integer('number')->after('id');
            $table->integer('tries')->default(0)->after('number');
            $table->integer('time')->default(0)->after('tries');
            $table->boolean('solved')->default(false)->after('time');
            $table->integer('score')->default(0)->after('solved');
        });
    }

    public function down()
    {
        Schema::table('challenges', function (Blueprint $table) {
            $table->dropColumn(['number', 'tries', 'time', 'solved', 'score']);
        });
    }
}

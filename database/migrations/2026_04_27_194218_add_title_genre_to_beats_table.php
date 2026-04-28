<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('beats', function (Blueprint $table) {
            $table->string('title');
            $table->string('genre')->nullable();
        });
    }

    public function down()
    {
        Schema::table('beats', function (Blueprint $table) {
            $table->dropColumn(['title', 'genre']);
        });
    }
};

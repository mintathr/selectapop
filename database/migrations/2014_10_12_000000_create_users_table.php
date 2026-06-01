<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('phone_number', false, true)->unique()->length(13);
            $table->string('name');
            $table->string('password');
            $table->boolean('is_admin')->default(0);
            $table->tinyInteger('block')->length(1)->default(0);
            $table->rememberToken();
            $table->timestamps();
        });
        DB::statement('ALTER TABLE users CHANGE phone_number phone_number BIGINT(13) UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE users CHANGE block block TINYINT(1) UNSIGNED NOT NULL DEFAULT 0');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}

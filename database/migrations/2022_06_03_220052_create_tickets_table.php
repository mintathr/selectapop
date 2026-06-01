<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTicketsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 10)->nullable()->unique();
            $table->string('phone_number', 13)->unique();
            $table->string('audience_name', 50);
            $table->integer('qty', false, true)->length(3)->nullable();
            $table->boolean('payment_status')->nullable(); //0=> belum divalidasi, 1=> true/ validasi ok
            $table->string('performance_name', 100);
            $table->double('ticket_price', 14, 2);
            $table->date('show_date');
            $table->time('show_time');
            $table->bigInteger('user_id')->nullable();
            $table->boolean('checkin_status')->nullable();
            $table->string('code_booked')->nullable();
            $table->dateTime('tgl_checkin')->nullable();
            $table->timestamps();
        });
        DB::statement('ALTER TABLE tickets CHANGE qty qty INT(3) UNSIGNED NULL');
        DB::statement('ALTER TABLE tickets CHANGE user_id user_id BIGINT UNSIGNED NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tickets');
    }
}

<?php

namespace Database\Seeders;

use App\Models\Audience\Ticket;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use phpDocumentor\Reflection\PseudoTypes\IntegerRange;
use Faker\Factory as Faker;

class TicketSeederTable extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $len = 10;
        $faker = Faker::create('id_ID');
        /* $this->call([
            TicketSeederTable::class,
        ]); */
        /* factory(Ticket::class, 3)->create(); */
        for ($i = 1; $i < 200; $i++) {
            DB::table('tickets')->insert([
                'ticket_number' => $faker->unique()->randomNumber(),
                'phone_number' => $faker->unique()->randomNumber(),
                'audience_name' => $faker->name,
                'performance_name' => Str::random(),
                'ticket_price' => $faker->randomNumber(),
                'show_date' => $faker->date,
                'show_time' => $faker->time()
            ]);
        }
    }
}

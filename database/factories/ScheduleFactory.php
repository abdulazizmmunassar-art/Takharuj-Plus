<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Schedule;
use Faker\Generator as Faker;

$factory->define(Schedule::class, function (Faker $faker) {

    return [
        'doctor_id' =>  $faker->numberBetween(1,30),
        'time_zone_id' =>212,
        'date' => $faker->dateTimeBetween($startDate = 'now', $endDate = '+30 days', $timezone = null),
        'start_time' => $faker->time($format = 'H:i A', $max ='+5 hours'),
        'end_time' =>$faker->time($format = 'H:i A', $max ='+5 hours'),
        'note' =>null,
        'type' =>1,
        'status' =>1,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

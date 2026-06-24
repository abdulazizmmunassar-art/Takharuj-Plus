<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Meeting;
use Faker\Generator as Faker;

$factory->define(Meeting::class, function (Faker $faker) {

    return [
        'instant_id' => $faker->randomDigitNotNull,
        'doctor_id' => $faker->randomDigitNotNull,
        'user_id' => $faker->randomDigitNotNull,
        'time_zone' => $faker->randomDigitNotNull,
        'start_time' => $faker->date('Y-m-d H:i:s'),
        'duration' => $faker->randomDigitNotNull,
        'comments' => $faker->text,
        'canceled_by' => $faker->randomDigitNotNull,
        'canceled_resone' => $faker->word,
        'resone_status' => $faker->text,
        'finished_date' => $faker->date('Y-m-d H:i:s'),
        'password' => $faker->word,
        'uuid' => $faker->word,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

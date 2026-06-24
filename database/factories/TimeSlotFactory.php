<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\TimeSlot;
use Faker\Generator as Faker;

$factory->define(TimeSlot::class, function (Faker $faker) {

    return [
        'schedule_id' => $faker->randomDigitNotNull,
        'price_minute_id' => $faker->randomDigitNotNull,
        'from_time' => $faker->word,
        'to_time' => $faker->word,
        'type' => $faker->word,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\PriceMinute;
use Faker\Generator as Faker;

$factory->define(PriceMinute::class, function (Faker $faker) {

    return [
        'doctor_id' => $faker->randomDigitNotNull,
        'minutes' => $faker->randomDigitNotNull,
        'price' => $faker->randomDigitNotNull,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\ConfigServiceProvider;
use Faker\Generator as Faker;

$factory->define(ConfigServiceProvider::class, function (Faker $faker) {

    return [
        'biller_id' => $faker->randomDigitNotNull,
        'service_id' => $faker->randomDigitNotNull,
        'channel_id' => $faker->randomDigitNotNull,
        'commission' => $faker->randomDigitNotNull,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

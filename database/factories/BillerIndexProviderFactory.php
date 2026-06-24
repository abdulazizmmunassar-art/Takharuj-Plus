<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\BillerIndexProvider;
use Faker\Generator as Faker;

$factory->define(BillerIndexProvider::class, function (Faker $faker) {

    return [
        'biller_id' => $faker->randomDigitNotNull,
        'channel_id' => $faker->randomDigitNotNull,
        'uuid' => $faker->randomDigitNotNull,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\PackageCounter;
use Faker\Generator as Faker;

$factory->define(PackageCounter::class, function (Faker $faker) {

    return [
        'package_id' => $faker->randomDigitNotNull,
        'package_service_id' => $faker->randomDigitNotNull,
        'value' => $faker->randomDigitNotNull,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

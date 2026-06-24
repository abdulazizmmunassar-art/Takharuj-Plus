<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\PackagePeriod;
use Faker\Generator as Faker;

$factory->define(PackagePeriod::class, function (Faker $faker) {

    return [
        'name_ar' => $faker->word,
        'name_en' => $faker->word,
        'price' => $faker->randomDigitNotNull,
        'total_days' => $faker->randomDigitNotNull,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

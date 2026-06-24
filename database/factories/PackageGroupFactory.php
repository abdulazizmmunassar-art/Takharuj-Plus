<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\PackageGroup;
use Faker\Generator as Faker;

$factory->define(PackageGroup::class, function (Faker $faker) {

    return [
        'name_ar' => $faker->word,
        'name_en' => $faker->word,
        'uuid' => $faker->word,
        'status' => $faker->word,
        'package_period_id' => $faker->randomDigitNotNull,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

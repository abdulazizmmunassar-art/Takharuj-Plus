<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\City;
use Faker\Generator as Faker;

$factory->define(City::class, function (Faker $faker) {

    return [
        'country_id' => $faker->randomDigitNotNull,
        'name_ar' => $faker->word,
        'name_en' => $faker->word,
        'latitude' => $faker->word,
        'longitude' => $faker->word,
        'arealocation' => $faker->word,
        'image' => $faker->text,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

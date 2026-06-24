<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Country;
use Faker\Generator as Faker;

$factory->define(Country::class, function (Faker $faker) {

    return [
        'short_name' => $faker->word,
        'name_ar' => $faker->word,
        'name_en' => $faker->word,
        'iso3' => $faker->word,
        'number_code' => $faker->word,
        'phone_code' => $faker->word,
        'latitude' => $faker->word,
        'longitude' => $faker->word,
        'image' => $faker->text,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

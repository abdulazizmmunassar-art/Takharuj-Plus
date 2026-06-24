<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\TimeZone;
use Faker\Generator as Faker;

$factory->define(TimeZone::class, function (Faker $faker) {

    return [
        'zone' => $faker->word,
        'gmt' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

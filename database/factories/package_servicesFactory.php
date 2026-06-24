<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\package_services;
use Faker\Generator as Faker;

$factory->define(package_services::class, function (Faker $faker) {

    return [
        'name' => $faker->word,
        'uuid' => $faker->word,
        'status' => $faker->word,
        'parent_id' => $faker->randomDigitNotNull,
        'has_parent' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

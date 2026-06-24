<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\PackageService;
use Faker\Generator as Faker;

$factory->define(PackageService::class, function (Faker $faker) {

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

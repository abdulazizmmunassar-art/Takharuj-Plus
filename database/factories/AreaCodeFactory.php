<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\AreaCode;
use Faker\Generator as Faker;

$factory->define(AreaCode::class, function (Faker $faker) {

    return [
        'areacode' => $faker->randomDigitNotNull,
        'sort_id' => $faker->randomDigitNotNull,
        'service_id' => $faker->randomDigitNotNull,
        'name' => $faker->word,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

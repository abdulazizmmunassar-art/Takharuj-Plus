<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Tax;
use Faker\Generator as Faker;

$factory->define(Tax::class, function (Faker $faker) {

    return [
        'tax_name' => $faker->word,
        'rate_percent' => $faker->word,
        'avail_from' => $faker->date('Y-m-d H:i:s'),
        'expire_date' => $faker->date('Y-m-d H:i:s'),
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

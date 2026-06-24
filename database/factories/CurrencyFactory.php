<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Currency;
use Faker\Generator as Faker;

$factory->define(Currency::class, function (Faker $faker) {

    return [
        'type' => $faker->word,
        'name' => $faker->word,
        'symbol' => $faker->word,
        'code' => $faker->word,
        'rate' => $faker->word,
        'logo' => $faker->word,
        'default' => $faker->word,
        'exchange_from' => $faker->word,
        'allow_address_creation' => $faker->word,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

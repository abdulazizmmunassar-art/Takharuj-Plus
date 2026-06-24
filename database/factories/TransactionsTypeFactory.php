<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\TransactionsType;
use Faker\Generator as Faker;

$factory->define(TransactionsType::class, function (Faker $faker) {

    return [
        'name' => $faker->word,
        'uuid' => $faker->word,
        'description' => $faker->word,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

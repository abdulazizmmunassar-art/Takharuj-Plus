<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\NumbersInterestYou;
use Faker\Generator as Faker;

$factory->define(NumbersInterestYou::class, function (Faker $faker) {

    return [
        'name' => $faker->word,
        'number' => $faker->word,
        'note' => $faker->text,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\types_stock;
use Faker\Generator as Faker;

$factory->define(types_stock::class, function (Faker $faker) {

    return [
        'name_ar' => $faker->word,
        'name_en' => $faker->word,
        'note' => $faker->text
    ];
});

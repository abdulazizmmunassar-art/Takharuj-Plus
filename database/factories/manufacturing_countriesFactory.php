<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\manufacturing_countries;
use Faker\Generator as Faker;

$factory->define(manufacturing_countries::class, function (Faker $faker) {

    return [
        'name_ar' => $faker->word,
        'name_en' => $faker->word,
        'note' => $faker->text
    ];
});

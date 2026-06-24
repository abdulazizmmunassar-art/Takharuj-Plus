<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\PackagesCategory;
use Faker\Generator as Faker;

$factory->define(PackagesCategory::class, function (Faker $faker) {

    return [
        'uuid' => $faker->word,
        'consulte_id' => $faker->randomDigitNotNull,
        'title_ar' => $faker->word,
        'title_en' => $faker->word,
        'image' => $faker->word,
        'options' => $faker->text,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

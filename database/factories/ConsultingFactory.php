<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Consulting;
use Faker\Generator as Faker;

$factory->define(Consulting::class, function (Faker $faker) {

    return [
        'title_ar' => $faker->word,
        'title_en' => $faker->word,
        'slug' => $faker->word,
        'abstract_ar' => $faker->text,
        'abstract_en' => $faker->text,
        'image' => $faker->word,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

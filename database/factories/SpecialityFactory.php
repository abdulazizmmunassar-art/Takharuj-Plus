<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Speciality;
use Faker\Generator as Faker;

$factory->define(Speciality::class, function (Faker $faker) {

    return [
        'consulte_id' => $faker->numberBetween(1,2),
        'parent_id' =>0,
        'title_ar' => $faker->word,
        'title_en' => $faker->word,
        'slug' => $faker->word,
        'abstract_ar' => $faker->text,
        'abstract_en' => $faker->text,
        'image' => $faker->word,
        'type' =>'main',
        'status' =>1,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

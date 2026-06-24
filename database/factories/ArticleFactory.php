<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Article;
use Faker\Generator as Faker;

$factory->define(Article::class, function (Faker $faker) {

    return [
        'title_ar' => $faker->word,
        'title_en' => $faker->word,
        'slug' => $faker->word,
        'description_ar' => $faker->text,
        'description_en' => $faker->text,
        'author_id' => $faker->randomDigitNotNull,
        'tags' => $faker->text,
        'views' => $faker->randomDigitNotNull,
        'likes' => $faker->randomDigitNotNull,
        'excerpt' => $faker->word,
        'image' => $faker->text,
        'banner' => $faker->text,
        'meta_description_ar' => $faker->text,
        'meta_description_en' => $faker->text,
        'is_featured' => $faker->word,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

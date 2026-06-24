<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Service;
use Faker\Generator as Faker;

$factory->define(Service::class, function (Faker $faker) {

    return [
        'uuid' => $faker->word,
        'sort_id' => $faker->randomDigitNotNull,
        'name_ar' => $faker->word,
        'name_en' => $faker->word,
        'description_ar' => $faker->text,
        'description_en' => $faker->text,
        'image' => $faker->word,
        'banner' => $faker->word,
        'icon' => $faker->word,
        'defulte_fees' => $faker->randomDigitNotNull,
        'seo_title_ar' => $faker->word,
        'seo_title_en' => $faker->word,
        'seo_description_ar' => $faker->word,
        'seo_description_en' => $faker->word,
        'seo_keywords_ar' => $faker->word,
        'seo_keywords_en' => $faker->word,
        'seo_url_slug_ar' => $faker->word,
        'seo_url_slug_en' => $faker->word,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\SadadPackage;
use Faker\Generator as Faker;

$factory->define(SadadPackage::class, function (Faker $faker) {

    return [
        'uuid' => $faker->word,
        'biller_id' => $faker->randomDigitNotNull,
        'service_id' => $faker->randomDigitNotNull,
        'sort_id' => $faker->randomDigitNotNull,
        'name' => $faker->word,
        'flag' => $faker->word,
        'subscribe_type' => $faker->word,
        'card_type' => $faker->word,
        'line_type' => $faker->word,
        'units' => $faker->randomDigitNotNull,
        'price_default' => $faker->word,
        'price_porsenal' => $faker->word,
        'price_commercial' => $faker->word,
        'description' => $faker->text,
        'code' => $faker->word,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

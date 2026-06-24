<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\ProviderCode;
use Faker\Generator as Faker;

$factory->define(ProviderCode::class, function (Faker $faker) {

    return [
        'package_id' => $faker->randomDigitNotNull,
        'channel_id' => $faker->randomDigitNotNull,
        'provider_code' => $faker->word,
        'provider_price' => $faker->word,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

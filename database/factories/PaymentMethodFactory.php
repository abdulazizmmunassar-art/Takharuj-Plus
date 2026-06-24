<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\PaymentMethod;
use Faker\Generator as Faker;

$factory->define(PaymentMethod::class, function (Faker $faker) {

    return [
        'type' => $faker->word,
        'uuid' => $faker->word,
        'title' => $faker->word,
        'description' => $faker->text,
        'bank_info' => $faker->text,
        'photo' => $faker->word,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

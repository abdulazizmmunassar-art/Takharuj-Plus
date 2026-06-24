<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Feedback;
use Faker\Generator as Faker;

$factory->define(Feedback::class, function (Faker $faker) {

    return [
        'avg_rating' => $faker->word,
        'comment' => $faker->text,
        'patient_id' => $faker->randomDigitNotNull,
        'keep_anonymous' => $faker->word,
        'status' => $faker->word,
        'user_id' => $faker->randomDigitNotNull,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

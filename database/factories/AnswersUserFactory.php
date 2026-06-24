<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\AnswersUser;
use Faker\Generator as Faker;

$factory->define(AnswersUser::class, function (Faker $faker) {

    return [
        'user_id' => $faker->randomDigitNotNull,
        'question_id' => $faker->randomDigitNotNull,
        'answer' => $faker->word,
        'answer_description' => $faker->text,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

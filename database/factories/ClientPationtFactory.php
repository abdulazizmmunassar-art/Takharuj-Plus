<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\ClientPationt;
use Faker\Generator as Faker;

$factory->define(ClientPationt::class, function (Faker $faker) {

    return [
        'user_id' => $faker->randomDigitNotNull,
        'city_id' => $faker->randomDigitNotNull,
        'fullname' => $faker->word,
        'birth_date' => $faker->word,
        'gender' => $faker->word,
        'social_status' => $faker->text,
        'educational_level' => $faker->text,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\packages_user;
use Faker\Generator as Faker;

$factory->define(packages_user::class, function (Faker $faker) {

    return [
        'user_id' => $faker->randomDigitNotNull,
        'package_group_id' => $faker->randomDigitNotNull,
        'start_join' => $faker->word,
        'end_join' => $faker->word,
        'cost' => $faker->randomDigitNotNull,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s'),
        'note' => $faker->text
    ];
});

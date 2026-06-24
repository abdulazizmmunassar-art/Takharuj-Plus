<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\PackagesUser;
use Faker\Generator as Faker;

$factory->define(PackagesUser::class, function (Faker $faker) {

    return [
        'user_id' => $faker->randomDigitNotNull,
        'package_id' => $faker->randomDigitNotNull,
        'start_join' => $faker->word,
        'end_join' => $faker->word,
        'cost' => $faker->randomDigitNotNull,
        'note' => $faker->text,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

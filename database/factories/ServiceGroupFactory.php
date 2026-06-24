<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\ServiceGroup;
use Faker\Generator as Faker;

$factory->define(ServiceGroup::class, function (Faker $faker) {

    return [
        'uuid' => $faker->word,
        'name' => $faker->word,
        'defulte_fees' => $faker->randomDigitNotNull,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

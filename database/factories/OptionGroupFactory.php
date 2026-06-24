<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\OptionGroup;
use Faker\Generator as Faker;

$factory->define(OptionGroup::class, function (Faker $faker) {

    return [
        'name' => $faker->word,
        'groupkey' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

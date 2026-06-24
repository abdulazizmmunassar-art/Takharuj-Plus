<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\ChannelProvider;
use Faker\Generator as Faker;

$factory->define(ChannelProvider::class, function (Faker $faker) {

    return [
        'channel_group_id' => $faker->randomDigitNotNull,
        'classname' => $faker->word,
        'uuid' => $faker->word,
        'sort_id' => $faker->randomDigitNotNull,
        'name' => $faker->word,
        'description' => $faker->text,
        'balance' => $faker->randomDigitNotNull,
        'commissione' => $faker->randomDigitNotNull,
        'timequerybalance' => $faker->date('Y-m-d H:i:s'),
        'logo' => $faker->word,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

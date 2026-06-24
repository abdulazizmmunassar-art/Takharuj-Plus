<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\SubAgent;
use Faker\Generator as Faker;

$factory->define(SubAgent::class, function (Faker $faker) {

    return [
        'name' => $faker->word,
        'uuid' => $faker->word,
        'user_id' => $faker->randomDigitNotNull,
        'parent_id' => $faker->randomDigitNotNull,
        'issub_agent' => $faker->word,
        'city_id' => $faker->randomDigitNotNull,
        'agent_group_id' => $faker->randomDigitNotNull,
        'address' => $faker->word,
        'latitude' => $faker->word,
        'longitude' => $faker->word,
        'phone' => $faker->word,
        'email' => $faker->word,
        'mobile' => $faker->word,
        'fax' => $faker->word,
        'information' => $faker->text,
        'admin_commission' => $faker->randomDigitNotNull,
        'maximum' => $faker->word,
        'minimum' => $faker->word,
        'note' => $faker->word,
        'logo' => $faker->word,
        'status' => $faker->word,
        'approved_by' => $faker->randomDigitNotNull,
        'approved_date' => $faker->date('Y-m-d H:i:s'),
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

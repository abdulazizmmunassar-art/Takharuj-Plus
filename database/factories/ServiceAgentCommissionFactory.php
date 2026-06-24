<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\ServiceAgentCommission;
use Faker\Generator as Faker;

$factory->define(ServiceAgentCommission::class, function (Faker $faker) {

    return [
        'service_group_id' => $faker->randomDigitNotNull,
        'agent_id' => $faker->randomDigitNotNull,
        'commission' => $faker->randomDigitNotNull,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

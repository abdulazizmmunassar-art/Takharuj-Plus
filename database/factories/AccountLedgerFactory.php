<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\AccountLedger;
use Faker\Generator as Faker;

$factory->define(AccountLedger::class, function (Faker $faker) {

    return [
        'name' => $faker->word,
        'accountnumber' => $faker->word,
        'parent_id' => $faker->randomDigitNotNull,
        'reference_id' => $faker->randomDigitNotNull,
        'currency_id' => $faker->randomDigitNotNull,
        'accounttype' => $faker->word,
        'description' => $faker->text,
        'extinfo' => $faker->text,
        'sort_id' => $faker->randomDigitNotNull,
        'created_by' => $faker->randomDigitNotNull,
        'updated_by' => $faker->randomDigitNotNull,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

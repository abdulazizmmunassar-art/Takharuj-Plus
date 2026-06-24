<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Transaction;
use Faker\Generator as Faker;

$factory->define(Transaction::class, function (Faker $faker) {

    return [
        'user_id' => $faker->randomDigitNotNull,
        'currency_id' => $faker->randomDigitNotNull,
        'transaction_ref' => $faker->word,
        'type' => $faker->word,
        'amount' => $faker->word,
        'description' => $faker->word,
        'transaction_type_id' => $faker->randomDigitNotNull,
        'invoice_id' => $faker->randomDigitNotNull,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

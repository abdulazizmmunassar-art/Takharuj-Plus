<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Invoice;
use Faker\Generator as Faker;

$factory->define(Invoice::class, function (Faker $faker) {

    return [
        'uuid' => $faker->word,
        'transaction_id' => $faker->word,
        'package_id' => $faker->randomDigitNotNull,
        'invoice_ref' => $faker->word,
        'invoice_type' => $faker->word,
        'invoice_data' => $faker->text,
        'subtotal' => $faker->randomDigitNotNull,
        'discount' => $faker->randomDigitNotNull,
        'tax' => $faker->randomDigitNotNull,
        'total' => $faker->randomDigitNotNull,
        'description' => $faker->word,
        'created_by' => $faker->randomDigitNotNull,
        'user_id' => $faker->randomDigitNotNull,
        'payment_date' => $faker->date('Y-m-d H:i:s'),
        'invoice_url' => $faker->text,
        'payment_detail' => $faker->text,
        'payment_status' => $faker->word,
        'payment_method' => $faker->word,
        'status' => $faker->word,
        'accepted_by' => $faker->randomDigitNotNull,
        'accepted_at' => $faker->date('Y-m-d H:i:s'),
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

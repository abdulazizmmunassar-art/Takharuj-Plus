<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Payment;
use Faker\Generator as Faker;

$factory->define(Payment::class, function (Faker $faker) {

    return [
        'uuid' => $faker->word,
        'user_id' => $faker->randomDigitNotNull,
        'coupon_id' => $faker->randomDigitNotNull,
        'package_id' => $faker->randomDigitNotNull,
        'method_id' => $faker->randomDigitNotNull,
        'token' => $faker->word,
        'payment_id' => $faker->word,
        'charge_id' => $faker->word,
        'refund_id' => $faker->word,
        'payment_name' => $faker->word,
        'payment_country' => $faker->word,
        'payment_state' => $faker->word,
        'payment_message' => $faker->word,
        'payment_cnumber' => $faker->word,
        'payment_phone' => $faker->randomDigitNotNull,
        'payment_address' => $faker->word,
        'payment_email' => $faker->word,
        'payment_status_return' => $faker->word,
        'payment_amount' => $faker->randomDigitNotNull,
        'payment_fee' => $faker->randomDigitNotNull,
        'payment_currency' => $faker->word,
        'payment_refunded' => $faker->randomDigitNotNull,
        'payment_amountFormat' => $faker->randomDigitNotNull,
        'payment_fee_format' => $faker->randomDigitNotNull,
        'payment_refunded_format' => $faker->randomDigitNotNull,
        'payment_ip' => $faker->word,
        'payment_callbackURL' => $faker->word,
        'payment_created_at' => $faker->word,
        'payment_apdated_at' => $faker->word,
        'payment_cardtype' => $faker->word,
        'payment_cardcompany' => $faker->word,
        'payable' => $faker->randomDigitNotNull,
        'tax' => $faker->randomDigitNotNull,
        'commission' => $faker->randomDigitNotNull,
        'discount' => $faker->randomDigitNotNull,
        'total' => $faker->randomDigitNotNull,
        'subtotal' => $faker->randomDigitNotNull,
        'description' => $faker->word,
        'payment_status' => $faker->word,
        'payment_method' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

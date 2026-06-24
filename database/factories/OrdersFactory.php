<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Orders;
use Faker\Generator as Faker;

$factory->define(Orders::class, function (Faker $faker) {

    return [
        'uuid' => $faker->word,
        'user_id' => $faker->randomDigitNotNull,
        'supplier_id' => $faker->randomDigitNotNull,
        'supplier_owner_id' => $faker->randomDigitNotNull,
        'branch_id' => $faker->randomDigitNotNull,
        'offer_id' => $faker->randomDigitNotNull,
        'name' => $faker->word,
        'phone' => $faker->word,
        'address' => $faker->word,
        'method_id' => $faker->randomDigitNotNull,
        'coupon_id' => $faker->randomDigitNotNull,
        'tax' => $faker->randomDigitNotNull,
        'total' => $faker->randomDigitNotNull,
        'subtotal' => $faker->randomDigitNotNull,
        'discount' => $faker->randomDigitNotNull,
        'note' => $faker->word,
        'qty_change' => $faker->word,
        'accept_qty' => $faker->word,
        'quantity_old' => $faker->randomDigitNotNull,
        'quantity' => $faker->randomDigitNotNull,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

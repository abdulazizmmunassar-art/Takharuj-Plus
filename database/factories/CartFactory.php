<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Cart;
use Faker\Generator as Faker;

$factory->define(Cart::class, function (Faker $faker) {

    return [
        'user_id' => $faker->randomDigitNotNull,
        'supplier_id' => $faker->randomDigitNotNull,
        'stock_id' => $faker->randomDigitNotNull,
        'offer_id' => $faker->randomDigitNotNull,
        'offer_item_id' => $faker->randomDigitNotNull,
        'note_shipping' => $faker->word,
        'price' => $faker->randomDigitNotNull,
        'tax' => $faker->randomDigitNotNull,
        'discount' => $faker->randomDigitNotNull,
        'delivery_data' => $faker->text,
        'quantity' => $faker->randomDigitNotNull,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

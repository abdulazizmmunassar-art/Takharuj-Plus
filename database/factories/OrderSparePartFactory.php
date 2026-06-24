<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\OrderSparePart;
use Faker\Generator as Faker;

$factory->define(OrderSparePart::class, function (Faker $faker) {

    return [
        'uuid' => $faker->word,
        'user_id' => $faker->randomDigitNotNull,
        'branch_id' => $faker->randomDigitNotNull,
        'supplier_id' => $faker->randomDigitNotNull,
        'anufacturing_countries_id' => $faker->randomDigitNotNull,
        'brand_id' => $faker->randomDigitNotNull,
        'types_stock_id' => $faker->randomDigitNotNull,
        'part_number' => $faker->word,
        'payment_method' => $faker->word,
        'deliverylocation' => $faker->word,
        'tax' => $faker->randomDigitNotNull,
        'total' => $faker->randomDigitNotNull,
        'subtotal' => $faker->randomDigitNotNull,
        'discount' => $faker->randomDigitNotNull,
        'note' => $faker->word,
        'quantity' => $faker->randomDigitNotNull,
        'suppliers_ref' => $faker->text,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\StockHistory;
use Faker\Generator as Faker;

$factory->define(StockHistory::class, function (Faker $faker) {

    return [
        'supplier_id' => $faker->randomDigitNotNull,
        'stock_id' => $faker->randomDigitNotNull,
        'history_type_id' => $faker->randomDigitNotNull,
        'order_item_id' => $faker->randomDigitNotNull,
        'branch_id' => $faker->randomDigitNotNull,
        'quantity' => $faker->randomDigitNotNull,
        'price' => $faker->randomDigitNotNull,
        'type' => $faker->word,
        'created_by' => $faker->randomDigitNotNull,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

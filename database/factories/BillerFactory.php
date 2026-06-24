<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Biller;
use Faker\Generator as Faker;

$factory->define(Biller::class, function (Faker $faker) {

    return [
        'bill_group_id' => $faker->randomDigitNotNull,
        'uuid' => $faker->word,
        'sort_id' => $faker->randomDigitNotNull,
        'name_ar' => $faker->word,
        'name_en' => $faker->word,
        'bill_number' => $faker->randomDigitNotNull,
        'converfactor' => $faker->randomDigitNotNull,
        'unit_price_customer' => $faker->randomDigitNotNull,
        'unit_price_agent' => $faker->randomDigitNotNull,
        'prefix_number' => $faker->randomDigitNotNull,
        'note' => $faker->word,
        'logo' => $faker->word,
        'status' => $faker->word,
        'hasoffer' => $faker->word,
        'haspackage' => $faker->word,
        'canqueryoffer' => $faker->word,
        'allowcheckbalance' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

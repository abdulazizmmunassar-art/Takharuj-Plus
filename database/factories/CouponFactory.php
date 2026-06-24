<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Coupon;
use Faker\Generator as Faker;

$factory->define(Coupon::class, function (Faker $faker) {

    return [
        'coupon_code' => $faker->word,
        'coupon_type' => $faker->word,
        'discount' => $faker->randomDigitNotNull,
        'image' => $faker->word,
        'coupon_limit' => $faker->randomDigitNotNull,
        'coupon_user_limit' => $faker->randomDigitNotNull,
        'usage' => $faker->randomDigitNotNull,
        'avail_from' => $faker->date('Y-m-d H:i:s'),
        'expiration' => $faker->date('Y-m-d H:i:s'),
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

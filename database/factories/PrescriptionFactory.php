<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Prescription;
use Faker\Generator as Faker;

$factory->define(Prescription::class, function (Faker $faker) {

    return [
        'uuid' => $faker->word,
        'consulte_type' => $faker->word,
        'order_id' => $faker->randomDigitNotNull,
        'consulte_id' => $faker->randomDigitNotNull,
        'doctor_id' => $faker->randomDigitNotNull,
        'user_id' => $faker->randomDigitNotNull,
        'speciality_id' => $faker->randomDigitNotNull,
        'prescription' => $faker->text,
        'main_problem' => $faker->text,
        'medical_history' => $faker->text,
        'impression' => $faker->text,
        'disease_date' => $faker->date('Y-m-d H:i:s'),
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

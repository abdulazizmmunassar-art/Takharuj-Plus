<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Appointment;
use Faker\Generator as Faker;

$factory->define(Appointment::class, function (Faker $faker) {

    return [
        'uuid' => $faker->word,
        'payment_id' => $faker->randomDigitNotNull,
        'time_slot_id' => $faker->randomDigitNotNull,
        'doctor_id' => $faker->randomDigitNotNull,
        'client_id' => $faker->randomDigitNotNull,
        'speciality_id' => $faker->randomDigitNotNull,
        'benefit_type' => $faker->word,
        'patient_relation' => $faker->word,
        'relation_other' => $faker->word,
        'patient_name' => $faker->word,
        'patient_age' => $faker->word,
        'patient_gender' => $faker->word,
        'comments' => $faker->text,
        'status' => $faker->word,
        'accepted_by' => $faker->randomDigitNotNull,
        'rejected_by' => $faker->randomDigitNotNull,
        'canceled_by' => $faker->randomDigitNotNull,
        'resone_status' => $faker->text,
        'accepted_date' => $faker->date('Y-m-d H:i:s'),
        'completed_date' => $faker->date('Y-m-d H:i:s'),
        'rejected_date' => $faker->date('Y-m-d H:i:s'),
        'canceled_date' => $faker->date('Y-m-d H:i:s'),
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

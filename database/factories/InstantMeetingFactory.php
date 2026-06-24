<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\InstantMeeting;
use Faker\Generator as Faker;

$factory->define(InstantMeeting::class, function (Faker $faker) {

    return [
        'uuid' => $faker->word,
        'doctor_id' => $faker->randomDigitNotNull,
        'user_id' => $faker->randomDigitNotNull,
        'coupon_id' => $faker->randomDigitNotNull,
        'package_id' => $faker->randomDigitNotNull,
        'currency_id' => $faker->randomDigitNotNull,
        'consulte_id' => $faker->randomDigitNotNull,
        'refund_id' => $faker->word,
        'charge_id' => $faker->word,
        'benefit_type' => $faker->word,
        'patient_relation' => $faker->word,
        'relation_other' => $faker->word,
        'patient_name' => $faker->word,
        'patient_age' => $faker->word,
        'patient_gender' => $faker->word,
        'consultor_gender' => $faker->word,
        'comments' => $faker->text,
        'specialties' => $faker->text,
        'accepted_by' => $faker->randomDigitNotNull,
        'rejected_by' => $faker->randomDigitNotNull,
        'canceled_by' => $faker->randomDigitNotNull,
        'rejected_resone' => $faker->word,
        'canceled_resone' => $faker->word,
        'accepted_date' => $faker->date('Y-m-d H:i:s'),
        'completed_date' => $faker->date('Y-m-d H:i:s'),
        'rejected_date' => $faker->date('Y-m-d H:i:s'),
        'canceled_date' => $faker->date('Y-m-d H:i:s'),
        'tax' => $faker->randomDigitNotNull,
        'commission' => $faker->randomDigitNotNull,
        'discount' => $faker->randomDigitNotNull,
        'total' => $faker->randomDigitNotNull,
        'subtotal' => $faker->randomDigitNotNull,
        'meeting_start_time' => $faker->date('Y-m-d H:i:s'),
        'meeting_duration' => $faker->randomDigitNotNull,
        'meeting_password' => $faker->word,
        'meeting_uuid' => $faker->word,
        'payment_status' => $faker->word,
        'payment_detail' => $faker->text,
        'payment_method' => $faker->word,
        'finished_meeting_date' => $faker->date('Y-m-d H:i:s'),
        'meeting_status' => $faker->word,
        'status' => $faker->word,
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

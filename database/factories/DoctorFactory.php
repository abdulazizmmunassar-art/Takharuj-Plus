<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Doctor;
use Faker\Generator as Faker;

$factory->define(Doctor::class, function (Faker $faker) {

    return [
        'user_id' => $faker->numberBetween(16,35),
        'country_id' => $faker->numberBetween(1,216),
        'consulte_id' => $faker->numberBetween(1,2),
        'fullname_ar' => $faker->word,
        'fullname_en' => $faker->word,
        'consulting_ar' => $faker->word,
        'consulting_en' => $faker->word,
        'year_experience' => $faker->numberBetween(5,50),
        'license_no' => $faker->ean13(),
        'license_organization' => $faker->word,
        'birth_date' =>  $faker->dateTimeBetween('-60 years','-5 years', $timezone = null),
        'languages' => $faker->text,
        'prefix' => $faker->randomElement(['mr', 'mrs','dr','prof','phd','mbbs']),
        'gender' => $faker->randomElement(['male', 'female']),
        'min_consulting' => $faker->randomElement(['hour', 'half']),
        'description_ar' => $faker->text,
        'description_en' => $faker->text,
        'curriculum_vitae' =>null,
        'experiences' =>'a:4:{i:0;a:4:{s:2:"ar";a:3:{s:9:"job_title";s:21:"تدريب وعلاج";s:5:"place";s:122:"مستشفى حلوان للصحة النفسية وعلاج الإدمان - وحدة الأطفال والمراهقين";s:11:"description";s:122:"مستشفى حلوان للصحة النفسية وعلاج الإدمان - وحدة الأطفال والمراهقين";}s:2:"en";a:3:{s:9:"job_title";s:22:"Training and treatment";s:5:"place";s:122:"مستشفى حلوان للصحة النفسية وعلاج الإدمان - وحدة الأطفال والمراهقين";s:11:"description";s:89:"Helwan Hospital for Mental Health and Addiction Treatment - Children and Adolescents Unit";}s:13:"starting_date";s:10:"2021-04-05";s:11:"ending_date";s:10:"2021-04-13";}i:1;a:4:{s:2:"ar";a:3:{s:9:"job_title";s:51:"دبلومة مكافحة وعلاج الإدمان";s:5:"place";s:122:"مستشفى حلوان للصحة النفسية وعلاج الإدمان - وحدة الأطفال والمراهقين";s:11:"description";s:51:"دبلومة مكافحة وعلاج الإدمان";}s:2:"en";a:3:{s:9:"job_title";s:42:"Diploma in Addiction Control and Treatment";s:5:"place";s:122:"مستشفى حلوان للصحة النفسية وعلاج الإدمان - وحدة الأطفال والمراهقين";s:11:"description";s:42:"Diploma in Addiction Control and Treatment";}s:13:"starting_date";s:10:"2021-04-14";s:11:"ending_date";s:10:"2021-04-26";}i:2;a:5:{s:2:"ar";a:3:{s:9:"job_title";s:21:"تدريب وعلاج";s:5:"place";s:122:"مستشفى حلوان للصحة النفسية وعلاج الإدمان - وحدة الأطفال والمراهقين";s:11:"description";s:140:"مستشفى مصر الجديدة للصحة النفسية وعلاج الإدمان (مستشفى المطار) - وحدة الإدمان";}s:2:"en";a:3:{s:9:"job_title";s:21:"تدريب وعلاج";s:5:"place";s:122:"مستشفى حلوان للصحة النفسية وعلاج الإدمان - وحدة الأطفال والمراهقين";s:11:"description";s:140:"مستشفى مصر الجديدة للصحة النفسية وعلاج الإدمان (مستشفى المطار) - وحدة الإدمان";}s:13:"starting_date";s:10:"2021-04-20";s:8:"Onthejob";s:4:"true";s:11:"ending_date";s:10:"2021-04-29";}i:3;a:5:{s:2:"ar";a:3:{s:9:"job_title";s:8:"sdasdasd";s:5:"place";s:9:"asdasdasd";s:11:"description";s:9:"asdasdasd";}s:2:"en";a:3:{s:9:"job_title";s:9:"asdasdasd";s:5:"place";s:9:"asdasdasd";s:11:"description";s:8:"asdasdsd";}s:13:"starting_date";s:10:"2021-04-20";s:8:"Onthejob";s:4:"true";s:11:"ending_date";s:4:"null";}}',
        'specializations' =>'',
        'educations' =>'a:1:{i:0;a:4:{s:2:"ar";a:2:{s:12:"degree_title";s:51:"دبلومة مكافحة وعلاج الإدمان";s:10:"university";s:4:"null";}s:2:"en";a:2:{s:12:"degree_title";s:42:"Diploma in Addiction Control and Treatment";s:10:"university";s:46:"The Egyptian Ministry of Health and Population";}s:13:"starting_date";s:10:"2021-04-07";s:11:"ending_date";s:10:"2021-04-20";}}',
        'educational_level' => $faker->text,
        'awards' =>'',
        'scientific_certificates' => 'a:1:{i:0;a:3:{s:2:"ar";a:2:{s:11:"certificate";s:17:"بك ليسانس";s:5:"place";s:36:"جامعة الملك عبدالله";}s:2:"en";a:2:{s:11:"certificate";s:17:"بك ليسانس";s:5:"place";s:36:"جامعة الملك عبدالله";}s:5:"years";s:1:"2";}}',
        'links_related' =>'a:2:{i:0;a:3:{s:2:"ar";a:1:{s:10:"link_title";s:16:"My facebook page";}s:2:"en";a:1:{s:10:"link_title";s:16:"My facebook page";}s:7:"linkURL";s:16:"My facebook page";}i:1;a:3:{s:2:"ar";a:1:{s:10:"link_title";s:6:"asdasd";}s:2:"en";a:1:{s:10:"link_title";s:6:"asdasd";}s:7:"linkURL";s:9:"asdasdasd";}}',
        'price_minutes' =>'',
        'downloads' =>'',
        'gallery' =>'',
        'gallery_videos' =>'',
        'created_at' => $faker->date('Y-m-d H:i:s'),
        'updated_at' => $faker->date('Y-m-d H:i:s')
    ];
});

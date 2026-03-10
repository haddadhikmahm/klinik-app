<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 50; $i++) {
            Patient::create([
                'nik' => $faker->unique()->nik(),
                'name' => $faker->name(),
                'date_of_birth' => $faker->dateTimeBetween('-60 years', '-5 years')->format('Y-m-d'),
                'gender' => $faker->randomElement(['male', 'female']),
                'address' => $faker->address(),
                'phone' => $faker->phoneNumber(),
                'email' => $faker->unique()->safeEmail(),
                'occupation' => $faker->jobTitle(),
            ]);
        }
    }
}

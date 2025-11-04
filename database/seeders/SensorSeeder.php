<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class SensorSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        $tipe = ['TMP2346', 'TMP3542', 'TMP2233', 'TMP2235'];

        for ($i = 0; $i < 100; $i++) {
            DB::table('sensor')->insert([
                'tipe' => $faker->randomElement($tipe),
                'deskripsi' => $faker->sentence(),
                'latitude' => $faker->latitude(-90, 90),
                'longitude' => $faker->longitude(-180, 180),
                'alamat' => $faker->address(),
                'nilai' => $faker->numberBetween(30, 100),
                'tanggal' => $faker->date(),
                'jam' => $faker->time(),
                'is_alarm' => $faker->boolean(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

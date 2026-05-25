<?php

namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        foreach (range(1, 5) as $i) {
            DB::table('partners')->insert([
                'name' => $faker->company,
                'logo_url' => $faker->imageUrl(200, 200, 'business', true, 'partner'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}



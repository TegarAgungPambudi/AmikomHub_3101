<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Partner;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create();

        for ($i = 0; $i < 5; $i++) {
            $company = $faker->company();
            Partner::create([
                'name' => $company,
                'logo_url' => 'https://placehold.co/200x200?text=' . urlencode($company),
            ]);
        }
    }
}

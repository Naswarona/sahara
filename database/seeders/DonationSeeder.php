<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Donation;

class DonationSeeder extends Seeder
{
    public function run(): void
    {
        Donation::create([
            'donor_name' => 'PT Peduli Nusantara',
            'contact' => '081234567890',
            'donation_date' => '2025-01-01',
        ]);

        Donation::create([
            'donor_name' => 'Komunitas Relawan Sahara',
            'contact' => 'relawan@sahara.org',
            'donation_date' => '2025-01-03',
        ]);

        Donation::create([
            'donor_name' => 'Individu Anonim',
            'contact' => null,
            'donation_date' => '2025-01-05',
        ]);
    }
}

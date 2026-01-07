<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Logistic;
use App\Models\Donation;

class LogisticSeeder extends Seeder
{
    public function run(): void
    {
        $donation1 = Donation::where('donor_name', 'PT Peduli Nusantara')->first();
        $donation2 = Donation::where('donor_name', 'Komunitas Relawan Sahara')->first();
        $donation3 = Donation::where('donor_name', 'Individu Anonim')->first();

        Logistic::create([
            'donation_id' => $donation1->id,
            'item_name' => 'Beras',
            'quantity' => 100,
            'unit' => 'kg',
            'status' => 'aman',
        ]);

        Logistic::create([
            'donation_id' => $donation2->id,
            'item_name' => 'Air Mineral',
            'quantity' => 20,
            'unit' => 'dus',
            'status' => 'kritis',
        ]);

        Logistic::create([
            'donation_id' => $donation3->id,
            'item_name' => 'Selimut',
            'quantity' => 30,
            'unit' => 'pcs',
            'status' => 'aman',
        ]);
    }
}

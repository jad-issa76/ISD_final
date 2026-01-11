<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicinePharmacySeeder extends Seeder
{
    public function run()
    {
        DB::table('medicine_pharmacy')->insert([
            ['medicine_id' => 1, 'pharmacy_id' => 1, 'price' => 5.00],
            ['medicine_id' => 1, 'pharmacy_id' => 2, 'price' => 4.50],
            ['medicine_id' => 2, 'pharmacy_id' => 1, 'price' => 6.00],
            ['medicine_id' => 3, 'pharmacy_id' => 3, 'price' => 3.00],
        ]);
    }
}

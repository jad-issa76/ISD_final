<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PharmacySeeder extends Seeder
{
    public function run()
    {
        DB::table('pharmacies')->insert([
            ['name' => 'City Pharmacy'],
            ['name' => 'Health Plus'],
            ['name' => 'Care Pharmacy'],
        ]);
    }
}

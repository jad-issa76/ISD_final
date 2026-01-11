<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicineSeeder extends Seeder
{
    public function run()
    {
        DB::table('medicines')->insert([
            ['name' => 'Panadol'],
            ['name' => 'Advil'],
            ['name' => 'Aspirin'],
            ['name' => 'Augmentin'],
        ]);
    }
}

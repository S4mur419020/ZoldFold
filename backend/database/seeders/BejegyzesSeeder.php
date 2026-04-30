<?php

namespace Database\Seeders;

use App\Models\bejegyzes;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BejegyzesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        bejegyzes::insert([
            ['tevekenyseg_id' => 2, 'osztaly_id' => 'szf2', 'allapot' => 1],
            ['tevekenyseg_id' => 2, 'osztaly_id' => 'szf1', 'allapot' => 0],
            ['tevekenyseg_id' => 4, 'osztaly_id' => 'fszf2', 'allapot' => 1],
            ['tevekenyseg_id' => 4, 'osztaly_id' => 'fszf2', 'allapot' => 0],
            ['tevekenyseg_id' => 5, 'osztaly_id' => 'szf2', 'allapot' => 1],
        ]);
    }
}

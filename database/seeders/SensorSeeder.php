<?php

namespace Database\Seeders;

use App\Models\Sensor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SensorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 10; $i++) {
            Sensor::create([
                'logam' => rand(0,1),
                'jarak' => rand(5,100),
                'created_at' => now()->subSeconds($i * 2),
            ]);
        }
    }
}

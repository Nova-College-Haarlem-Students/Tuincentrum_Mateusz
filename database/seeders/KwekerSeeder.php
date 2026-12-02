<?php

namespace Database\Seeders;

use App\Models\Kweker;
use Illuminate\Database\Seeder;

class KwekerSeeder extends Seeder
{
    public function run(): void
    {
        Kweker::insert([
            ['naam' => 'Kwekerij De Groene Duim', 'plaats' => 'Aalsmeer'],
            ['naam' => 'Van Dijk Planten', 'plaats' => 'Boskoop'],
            ['naam' => 'Cactuskwekerij Zonnig', 'plaats' => 'Naaldwijk'],
        ]);
    }
}
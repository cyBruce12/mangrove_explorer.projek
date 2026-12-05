<?php

namespace Database\Seeders;

use App\Models\Species;
use Illuminate\Database\Seeder;

class SpeciesSampleSeeder extends Seeder
{
    public function run(): void
    {
        $species = [
            ['code' => 'SP-01', 'scientific_name' => 'Rhizophora apiculata', 'common_name' => 'Bakau Minyak', 'family' => 'Rhizophoraceae', 'status' => 'published'],
            ['code' => 'SP-02', 'scientific_name' => 'Avicennia marina', 'common_name' => 'Api-api Putih', 'family' => 'Acanthaceae', 'status' => 'published'],
            ['code' => 'SP-03', 'scientific_name' => 'Sonneratia alba', 'common_name' => 'Pidada Merah', 'family' => 'Lythraceae', 'status' => 'published'],
        ];

        foreach ($species as $s) {
            Species::updateOrCreate(['code' => $s['code']], $s);
        }
    }
}
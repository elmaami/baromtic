<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            ['nom' => 'Dakar', 'code' => 'DK', 'type_zone' => 'urbain'],
            ['nom' => 'Thiès', 'code' => 'TH', 'type_zone' => 'mixte'],
            ['nom' => 'Diourbel', 'code' => 'DB', 'type_zone' => 'mixte'],
            ['nom' => 'Fatick', 'code' => 'FK', 'type_zone' => 'rural'],
            ['nom' => 'Kaolack', 'code' => 'KL', 'type_zone' => 'mixte'],
            ['nom' => 'Kaffrine', 'code' => 'KF', 'type_zone' => 'rural'],
            ['nom' => 'Kédougou', 'code' => 'KE', 'type_zone' => 'rural'],
            ['nom' => 'Kolda', 'code' => 'KD', 'type_zone' => 'rural'],
            ['nom' => 'Louga', 'code' => 'LG', 'type_zone' => 'rural'],
            ['nom' => 'Matam', 'code' => 'MT', 'type_zone' => 'rural'],
            ['nom' => 'Saint-Louis', 'code' => 'SL', 'type_zone' => 'mixte'],
            ['nom' => 'Sédhiou', 'code' => 'SE', 'type_zone' => 'rural'],
            ['nom' => 'Tambacounda', 'code' => 'TC', 'type_zone' => 'rural'],
            ['nom' => 'Ziguinchor', 'code' => 'ZG', 'type_zone' => 'mixte'],
        ];

        foreach ($regions as $region) {
            Region::updateOrCreate(['code' => $region['code']], $region);
        }
    }
}

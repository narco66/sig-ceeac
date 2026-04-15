<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CoordinateReferenceSystemsSeeder extends Seeder
{
    public function run(): void
    {
        $systems = [
            [
                'srid' => 4326, 'code' => 'EPSG:4326',
                'name' => 'WGS 84',
                'description' => 'Système géodésique mondial 1984, coordonnées géographiques (lat/lon)',
                'type' => 'geographic', 'datum' => 'WGS84', 'unit' => 'degree',
                'area_of_use' => 'Monde entier', 'is_default' => true, 'is_active' => true,
            ],
            [
                'srid' => 3857, 'code' => 'EPSG:3857',
                'name' => 'WGS 84 / Pseudo-Mercator',
                'description' => 'Mercator sphérique, utilisé par OpenStreetMap, Google Maps',
                'type' => 'projected', 'datum' => 'WGS84', 'unit' => 'metre',
                'area_of_use' => 'Monde entier (web)', 'is_default' => false, 'is_active' => true,
            ],
            [
                'srid' => 32632, 'code' => 'EPSG:32632',
                'name' => 'WGS 84 / UTM zone 32N',
                'description' => 'UTM zone 32N — Afrique centrale ouest',
                'type' => 'projected', 'datum' => 'WGS84', 'unit' => 'metre',
                'area_of_use' => 'Zone UTM 32N', 'is_default' => false, 'is_active' => true,
            ],
            [
                'srid' => 32633, 'code' => 'EPSG:32633',
                'name' => 'WGS 84 / UTM zone 33N',
                'description' => 'UTM zone 33N — Afrique centrale',
                'type' => 'projected', 'datum' => 'WGS84', 'unit' => 'metre',
                'area_of_use' => 'Zone UTM 33N', 'is_default' => false, 'is_active' => true,
            ],
            [
                'srid' => 32634, 'code' => 'EPSG:32634',
                'name' => 'WGS 84 / UTM zone 34N',
                'description' => 'UTM zone 34N — Afrique centrale est',
                'type' => 'projected', 'datum' => 'WGS84', 'unit' => 'metre',
                'area_of_use' => 'Zone UTM 34N', 'is_default' => false, 'is_active' => true,
            ],
            [
                'srid' => 32735, 'code' => 'EPSG:32735',
                'name' => 'WGS 84 / UTM zone 35S',
                'description' => 'UTM zone 35S — Afrique centrale sud-est',
                'type' => 'projected', 'datum' => 'WGS84', 'unit' => 'metre',
                'area_of_use' => 'Zone UTM 35S', 'is_default' => false, 'is_active' => true,
            ],
        ];

        foreach ($systems as $data) {
            DB::table('coordinate_reference_systems')->updateOrInsert(
                ['srid' => $data['srid']],
                array_merge($data, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        $this->command->info('Systèmes de coordonnées créés.');
    }
}

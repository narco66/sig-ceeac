<?php

namespace Database\Seeders;

use Database\Seeders\Support\CeeacDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountriesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (CeeacDemoData::countries() as $country) {
            $payload = [
                'name' => $country['name'],
                'name_en' => $country['name_en'],
                'name_pt' => $country['name_pt'],
                'iso2' => $country['iso2'],
                'iso3' => $country['iso3'],
                'phone_code' => $country['phone_code'],
                'capital' => $country['capital'],
                'currency_code' => $country['currency_code'],
                'currency_name' => $country['currency_name'],
                'official_language' => $country['official_language'],
                'area_km2' => $country['area_km2'],
                'population' => $country['population'],
                'is_member' => true,
                'is_active' => true,
                'flag_path' => 'flags/' . strtolower($country['iso2']) . '.svg',
                'centroid_lat' => $country['centroid_lat'],
                'centroid_lng' => $country['centroid_lng'],
                'metadata' => json_encode([
                    'bbox' => $country['bbox'],
                    'cities_count' => count($country['cities']),
                    'administrative_units_count' => count($country['units']),
                ]),
                'updated_at' => now(),
            ];

            try {
                $id = DB::table('countries')->where('iso2', $country['iso2'])->value('id');

                if ($id) {
                    DB::table('countries')->where('id', $id)->update($payload);
                } else {
                    $id = DB::table('countries')->insertGetId($payload + ['created_at' => now()]);
                }

                DB::statement(
                    'UPDATE countries SET boundary = ST_GeomFromText(?, 4326) WHERE id = ?',
                    [CeeacDemoData::bboxPolygonWkt($country['bbox']), $id]
                );
            } catch (\Throwable $e) {
                $this->command->warn("  ⚠ {$country['iso2']} — {$e->getMessage()}");
            }
        }
    }
}

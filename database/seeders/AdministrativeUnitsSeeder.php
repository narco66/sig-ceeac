<?php

namespace Database\Seeders;

use Database\Seeders\Support\CeeacDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdministrativeUnitsSeeder extends Seeder
{
    public function run(): void
    {
        $countryIds = DB::table('countries')->pluck('id', 'iso2');
        $levelIds = DB::table('administrative_levels')
            ->get()
            ->keyBy(fn(object $row) => $row->country_id . ':' . $row->level);

        foreach (CeeacDemoData::countries() as $iso => $country) {
            $countryId = $countryIds[$iso] ?? null;
            $levelId = $levelIds->get($countryId . ':1')?->id;

            if (! $countryId || ! $levelId) {
                continue;
            }

            foreach ($country['units'] as $unit) {
                $bbox = CeeacDemoData::bboxAround($unit['lat'], $unit['lng']);

                $id = DB::table('administrative_units')->updateOrInsert(
                    ['code' => $unit['code']],
                    [
                        'country_id' => $countryId,
                        'level_id' => $levelId,
                        'parent_id' => null,
                        'name' => $unit['name'],
                        'name_local' => $unit['name'],
                        'code' => $unit['code'],
                        'pcode' => $unit['code'],
                        'centroid_lat' => $unit['lat'],
                        'centroid_lng' => $unit['lng'],
                        'area_km2' => $unit['area_km2'],
                        'population' => $unit['population'],
                        'population_year' => 2024,
                        'is_active' => true,
                        'metadata' => json_encode(['capital' => in_array($unit['name'], array_column($country['cities'], 'name'), true)]),
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );

                $unitId = DB::table('administrative_units')->where('code', $unit['code'])->value('id');
                if ($unitId) {
                    DB::statement(
                        'UPDATE administrative_units SET boundary = ST_GeomFromText(?, 4326) WHERE id = ?',
                        [CeeacDemoData::bboxPolygonWkt($bbox), $unitId]
                    );
                }
            }
        }
    }
}

<?php

namespace Database\Seeders;

use Database\Seeders\Support\CeeacDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdministrativeLevelsSeeder extends Seeder
{
    public function run(): void
    {
        $countryIds = DB::table('countries')->pluck('id', 'iso2');

        foreach (CeeacDemoData::countries() as $iso => $country) {
            $countryId = $countryIds[$iso] ?? null;
            if (! $countryId) {
                continue;
            }

            foreach ($country['levels'] as $level => $label) {
                DB::table('administrative_levels')->updateOrInsert(
                    ['country_id' => $countryId, 'level' => $level],
                    [
                        'name' => $label,
                        'name_local' => $label,
                        'description' => "Niveau administratif {$level} pour {$country['name']}.",
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}

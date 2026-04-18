<?php

namespace Database\Seeders;

use Database\Seeders\Support\CeeacDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganisationsSeeder extends Seeder
{
    public function run(): void
    {
        $countryIds = DB::table('countries')->pluck('id', 'iso2');

        foreach (CeeacDemoData::regionalOrganisations() as $organisation) {
            DB::table('organisations')->updateOrInsert(
                ['acronym' => $organisation['acronym']],
                [
                    'country_id' => $organisation['country_iso'] ? ($countryIds[$organisation['country_iso']] ?? null) : null,
                    'parent_id' => null,
                    'name' => $organisation['name'],
                    'acronym' => $organisation['acronym'],
                    'type' => $organisation['type'],
                    'description' => 'Organisation institutionnelle de reference pour la demonstration region CEEAC.',
                    'website' => 'https://demo.sig-ceeac.org/' . strtolower($organisation['acronym']),
                    'email' => strtolower($organisation['acronym']) . '@sig-ceeac.org',
                    'phone' => '+241 01 00 00 00',
                    'address' => 'Siege institutionnel',
                    'city' => $organisation['city'],
                    'is_active' => true,
                    'metadata' => json_encode(['scope' => 'regional']),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        foreach (CeeacDemoData::nationalOrganisations() as $iso => $items) {
            $countryId = $countryIds[$iso] ?? null;
            if (! $countryId) {
                continue;
            }

            foreach ($items as $organisation) {
                DB::table('organisations')->updateOrInsert(
                    ['acronym' => $organisation['acronym']],
                    [
                        'country_id' => $countryId,
                        'parent_id' => null,
                        'name' => $organisation['name'],
                        'acronym' => $organisation['acronym'],
                        'type' => $organisation['type'],
                        'description' => 'Organisation nationale rattachee au dispositif institutionnel de demonstration SIG-CEEAC.',
                        'website' => 'https://demo.sig-ceeac.org/' . strtolower($organisation['acronym']),
                        'email' => strtolower($organisation['acronym']) . '@sig-ceeac.org',
                        'phone' => '+237 6 70 00 00 00',
                        'address' => 'Boulevard de la cooperation regionale',
                        'city' => $organisation['city'],
                        'is_active' => true,
                        'metadata' => json_encode(['scope' => 'national', 'country_iso' => $iso]),
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}

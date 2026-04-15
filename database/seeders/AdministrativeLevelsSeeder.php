<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdministrativeLevelsSeeder extends Seeder
{
    public function run(): void
    {
        $now      = now();
        $countries = DB::table('countries')->pluck('id', 'iso2');

        /*
         * 2 niveaux par pays :
         *   level 1 = Région / Province / Wilaya  (selon les pays)
         *   level 2 = Département / District / Arrondissement
         */
        $levels = [
            // Cameroun
            ['iso' => 'CM', 'level' => 1, 'name' => 'Région',           'name_local' => 'Région',       'desc' => '10 régions du Cameroun'],
            ['iso' => 'CM', 'level' => 2, 'name' => 'Département',      'name_local' => 'Département',  'desc' => '58 départements'],

            // RDC
            ['iso' => 'CD', 'level' => 1, 'name' => 'Province',         'name_local' => 'Mkoa',         'desc' => '26 provinces de la RDC'],
            ['iso' => 'CD', 'level' => 2, 'name' => 'Territoire',       'name_local' => 'Wilaya',       'desc' => 'Découpages sous-provinciaux'],

            // Gabon
            ['iso' => 'GA', 'level' => 1, 'name' => 'Province',         'name_local' => 'Province',     'desc' => '9 provinces du Gabon'],
            ['iso' => 'GA', 'level' => 2, 'name' => 'Département',      'name_local' => 'Département',  'desc' => '47 départements'],

            // Congo
            ['iso' => 'CG', 'level' => 1, 'name' => 'Département',      'name_local' => 'Département',  'desc' => '12 départements du Congo'],
            ['iso' => 'CG', 'level' => 2, 'name' => 'District',         'name_local' => 'District',     'desc' => 'Districts et arrondissements'],

            // Tchad
            ['iso' => 'TD', 'level' => 1, 'name' => 'Province',         'name_local' => 'Wilaya',       'desc' => '23 provinces du Tchad'],
            ['iso' => 'TD', 'level' => 2, 'name' => 'Département',      'name_local' => 'Mantika',      'desc' => 'Découpages sous-provinciaux'],

            // RCA
            ['iso' => 'CF', 'level' => 1, 'name' => 'Préfecture',       'name_local' => 'Préfecture',   'desc' => '16 préfectures et 2 communes spéciales'],
            ['iso' => 'CF', 'level' => 2, 'name' => 'Sous-préfecture',  'name_local' => 'Sous-préfecture','desc' => 'Découpages administratifs de base'],

            // Angola
            ['iso' => 'AO', 'level' => 1, 'name' => 'Province',         'name_local' => 'Província',    'desc' => '18 provinces de l\'Angola'],
            ['iso' => 'AO', 'level' => 2, 'name' => 'Município',        'name_local' => 'Município',    'desc' => 'Découpages municipaux'],

            // Guinée Équatoriale
            ['iso' => 'GQ', 'level' => 1, 'name' => 'Province',         'name_local' => 'Provincia',    'desc' => '8 provinces de la Guinée Équatoriale'],
            ['iso' => 'GQ', 'level' => 2, 'name' => 'District',         'name_local' => 'Distrito',     'desc' => 'Districts'],

            // Burundi
            ['iso' => 'BI', 'level' => 1, 'name' => 'Province',         'name_local' => 'Intara',       'desc' => '18 provinces du Burundi'],
            ['iso' => 'BI', 'level' => 2, 'name' => 'Commune',          'name_local' => 'Komine',       'desc' => '119 communes'],

            // Rwanda
            ['iso' => 'RW', 'level' => 1, 'name' => 'Province',         'name_local' => 'Intara',       'desc' => '5 provinces du Rwanda'],
            ['iso' => 'RW', 'level' => 2, 'name' => 'District',         'name_local' => 'Akarere',      'desc' => '30 districts'],

            // Sao Tomé-et-Príncipe
            ['iso' => 'ST', 'level' => 1, 'name' => 'District',         'name_local' => 'Distrito',     'desc' => '7 districts + région autonome'],
            ['iso' => 'ST', 'level' => 2, 'name' => 'Localité',         'name_local' => 'Localidade',   'desc' => 'Subdivisions locales'],
        ];

        foreach ($levels as $lvl) {
            $countryId = $countries[$lvl['iso']] ?? null;
            if (! $countryId) continue;

            DB::table('administrative_levels')->updateOrInsert(
                ['country_id' => $countryId, 'level' => $lvl['level']],
                [
                    'country_id'  => $countryId,
                    'level'       => $lvl['level'],
                    'name'        => $lvl['name'],
                    'name_local'  => $lvl['name_local'],
                    'description' => $lvl['desc'],
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]
            );
        }

        $this->command->info(count($levels) . ' niveaux administratifs créés.');
    }
}

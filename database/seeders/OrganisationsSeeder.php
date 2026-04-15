<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganisationsSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $countries = DB::table('countries')->pluck('id', 'iso2');

        // ── 1. Organisations internationales & régionales (sans pays) ──────
        $international = [
            [
                'name'        => 'Commission de la CEEAC',
                'acronym'     => 'CEEAC',
                'type'        => 'regional',
                'description' => 'Communauté Économique des États de l\'Afrique Centrale. Principale organisation d\'intégration régionale regroupant 11 États membres.',
                'website'     => 'https://www.ceeac-eccas.org',
                'email'       => 'sg@ceeac-eccas.org',
                'city'        => 'Libreville',
                'country_iso' => 'GA',
            ],
            [
                'name'        => 'Commission des Forêts d\'Afrique Centrale',
                'acronym'     => 'COMIFAC',
                'type'        => 'regional',
                'description' => 'Organisation intergouvernementale chargée de l\'orientation, l\'harmonisation et le suivi des politiques forestières en Afrique centrale.',
                'website'     => 'https://www.comifac.org',
                'email'       => 'contact@comifac.org',
                'city'        => 'Yaoundé',
                'country_iso' => 'CM',
            ],
            [
                'name'        => 'Communauté Économique et Monétaire de l\'Afrique Centrale',
                'acronym'     => 'CEMAC',
                'type'        => 'regional',
                'description' => 'Union économique et monétaire regroupant 6 États d\'Afrique centrale partageant le franc CFA.',
                'website'     => 'https://www.cemac.int',
                'email'       => 'contact@cemac.int',
                'city'        => 'Bangui',
                'country_iso' => 'CF',
            ],
            [
                'name'        => 'Programme des Nations Unies pour le Développement — Afrique centrale',
                'acronym'     => 'PNUD/UNDP',
                'type'        => 'international',
                'description' => 'Bureau régional PNUD pour l\'Afrique centrale, appui aux programmes de développement durable.',
                'website'     => 'https://www.undp.org',
                'email'       => 'registry.africa@undp.org',
                'city'        => 'Yaoundé',
                'country_iso' => 'CM',
            ],
            [
                'name'        => 'Banque Africaine de Développement',
                'acronym'     => 'BAD',
                'type'        => 'international',
                'description' => 'Institution financière de développement multilatérale africaine, financement des grands projets d\'infrastructure régionale.',
                'website'     => 'https://www.afdb.org',
                'email'       => 'afdb@afdb.org',
                'city'        => 'Abidjan',
                'country_iso' => null,
            ],
            [
                'name'        => 'Banque Mondiale — Région Afrique centrale',
                'acronym'     => 'BM/WB',
                'type'        => 'international',
                'description' => 'Groupe de la Banque Mondiale, principal bailleur de fonds des projets de développement en Afrique centrale.',
                'website'     => 'https://www.worldbank.org',
                'email'       => 'info@worldbank.org',
                'city'        => 'Washington',
                'country_iso' => null,
            ],
            [
                'name'        => 'Agence Française de Développement',
                'acronym'     => 'AFD',
                'type'        => 'international',
                'description' => 'Agence publique française de développement, active sur les programmes eau, forêts et transport en Afrique centrale.',
                'website'     => 'https://www.afd.fr',
                'email'       => 'contact@afd.fr',
                'city'        => 'Paris',
                'country_iso' => null,
            ],
            [
                'name'        => 'Union Européenne — Délégation pour l\'Afrique centrale',
                'acronym'     => 'UE/EU',
                'type'        => 'international',
                'description' => 'Délégation de l\'Union Européenne, coordination des programmes FED et APF pour l\'Afrique centrale.',
                'website'     => 'https://eeas.europa.eu',
                'email'       => 'delegation-african-union@eeas.europa.eu',
                'city'        => 'Libreville',
                'country_iso' => 'GA',
            ],
            [
                'name'        => 'Organisation des Nations Unies pour l\'Alimentation et l\'Agriculture',
                'acronym'     => 'FAO',
                'type'        => 'international',
                'description' => 'Bureau régional FAO pour l\'Afrique centrale, appui technique aux programmes agricoles et forestiers.',
                'website'     => 'https://www.fao.org',
                'email'       => 'fao-sl@fao.org',
                'city'        => 'Libreville',
                'country_iso' => 'GA',
            ],
        ];

        // ── 2. Organisations nationales ──────────────────────────────────
        $national = [
            // Cameroun
            ['iso' => 'CM', 'name' => 'Ministère des Forêts et de la Faune du Cameroun',         'acronym' => 'MINFOF',   'type' => 'government', 'city' => 'Yaoundé'],
            ['iso' => 'CM', 'name' => 'Institut National de Cartographie du Cameroun',            'acronym' => 'INC',      'type' => 'public',     'city' => 'Yaoundé'],
            ['iso' => 'CM', 'name' => 'Ministère des Travaux Publics du Cameroun',                'acronym' => 'MINTP',    'type' => 'government', 'city' => 'Yaoundé'],
            ['iso' => 'CM', 'name' => 'Centre de Recherches Hydrologiques du Cameroun',           'acronym' => 'CRH-CM',   'type' => 'research',   'city' => 'Yaoundé'],
            // RDC
            ['iso' => 'CD', 'name' => 'Ministère de l\'Environnement et Développement Durable RDC','acronym' => 'MEDD-RDC', 'type' => 'government', 'city' => 'Kinshasa'],
            ['iso' => 'CD', 'name' => 'Institut Géographique du Congo',                           'acronym' => 'IGC',      'type' => 'public',     'city' => 'Kinshasa'],
            ['iso' => 'CD', 'name' => 'Agence Congolaise de l\'Environnement',                    'acronym' => 'ACE',      'type' => 'public',     'city' => 'Kinshasa'],
            // Gabon
            ['iso' => 'GA', 'name' => 'Agence Nationale des Parcs Nationaux du Gabon',            'acronym' => 'ANPN',     'type' => 'public',     'city' => 'Libreville'],
            ['iso' => 'GA', 'name' => 'Centre National de Cartographie et de Télédétection',      'acronym' => 'CNTG',     'type' => 'public',     'city' => 'Libreville'],
            ['iso' => 'GA', 'name' => 'Direction Générale des Eaux et Forêts du Gabon',           'acronym' => 'DGEF-GA',  'type' => 'government', 'city' => 'Libreville'],
            // Congo
            ['iso' => 'CG', 'name' => 'Ministère de l\'Aménagement du Territoire du Congo',       'acronym' => 'MAT-CG',   'type' => 'government', 'city' => 'Brazzaville'],
            ['iso' => 'CG', 'name' => 'Institut Géographique National du Congo',                  'acronym' => 'IGN-CG',   'type' => 'public',     'city' => 'Brazzaville'],
            // Tchad
            ['iso' => 'TD', 'name' => 'Ministère de l\'Environnement du Tchad',                   'acronym' => 'ME-TD',    'type' => 'government', 'city' => "N'Djaména"],
            ['iso' => 'TD', 'name' => 'Institut National de Cartographie du Tchad',               'acronym' => 'INC-TD',   'type' => 'public',     'city' => "N'Djaména"],
            // RCA
            ['iso' => 'CF', 'name' => 'Ministère des Eaux, Forêts, Chasse et Pêche de la RCA',   'acronym' => 'MEFCP',    'type' => 'government', 'city' => 'Bangui'],
            // Angola
            ['iso' => 'AO', 'name' => 'Ministério do Ambiente de Angola',                         'acronym' => 'MINAMB',   'type' => 'government', 'city' => 'Luanda'],
            ['iso' => 'AO', 'name' => 'Instituto Geográfico e Cadastral de Angola',               'acronym' => 'IGCA',     'type' => 'public',     'city' => 'Luanda'],
            // Guinée Équatoriale
            ['iso' => 'GQ', 'name' => 'Ministerio de Pesca y Medio Ambiente de Guinea Ecuatorial','acronym' => 'MPMA-GQ',  'type' => 'government', 'city' => 'Malabo'],
            // Rwanda
            ['iso' => 'RW', 'name' => 'Rwanda Land Management and Use Authority',                 'acronym' => 'RLMUA',    'type' => 'public',     'city' => 'Kigali'],
            // Burundi
            ['iso' => 'BI', 'name' => 'Institut Géographique du Burundi',                         'acronym' => 'IGEBU',    'type' => 'public',     'city' => 'Gitega'],
        ];

        foreach ($international as $org) {
            $countryId = isset($org['country_iso']) && $org['country_iso'] ? ($countries[$org['country_iso']] ?? null) : null;
            DB::table('organisations')->updateOrInsert(
                ['acronym' => $org['acronym']],
                [
                    'parent_id'   => null,
                    'country_id'  => $countryId,
                    'name'        => $org['name'],
                    'acronym'     => $org['acronym'],
                    'type'        => $org['type'],
                    'description' => $org['description'] ?? null,
                    'website'     => $org['website'] ?? null,
                    'email'       => $org['email'] ?? null,
                    'city'        => $org['city'] ?? null,
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]
            );
        }

        foreach ($national as $org) {
            $countryId = $countries[$org['iso']] ?? null;
            DB::table('organisations')->updateOrInsert(
                ['acronym' => $org['acronym']],
                [
                    'parent_id'   => null,
                    'country_id'  => $countryId,
                    'name'        => $org['name'],
                    'acronym'     => $org['acronym'],
                    'type'        => $org['type'],
                    'description' => 'Organisme national de référence pour la gestion de l\'information géographique.',
                    'city'        => $org['city'],
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]
            );
        }

        $total = count($international) + count($national);
        $this->command->info("{$total} organisations créées.");
    }
}

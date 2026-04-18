<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectsSeeder extends Seeder
{
    public function run(): void
    {
        $organisationIds = DB::table('organisations')->pluck('id', 'acronym');
        $domainIds = DB::table('thematic_domains')->pluck('id', 'code');
        $countryIds = DB::table('countries')->pluck('id', 'iso2');
        $layerIds = DB::table('sig_layers')->pluck('id', 'code');
        $userIds = DB::table('users')->pluck('id', 'email');

        $projects = [
            ['code' => 'PRJ-INF-CEEAC-01', 'title' => 'PAIRAC III - Corridors routiers et logistiqes regionales', 'domain' => 'TRN', 'organisation' => 'CEEAC', 'lead' => 'e.nguema@sig-ceeac.org', 'status' => 'active', 'priority' => 'critical', 'budget' => 1200000000, 'currency' => 'USD', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'TD'], 'layers' => ['TRN-ROU-CEEAC-01', 'TRN-COR-CEEAC-01', 'TRN-MAR-CEEAC-01'], 'members' => ['jp.mvondo@sig-ceeac.org', 'a.kabongo@sig-ceeac.org']],
            ['code' => 'PRJ-ENE-CEEAC-01', 'title' => 'Interconnexion energetique Afrique centrale', 'domain' => 'ENE', 'organisation' => 'CEEAC', 'lead' => 'a.kabongo@sig-ceeac.org', 'status' => 'active', 'priority' => 'high', 'budget' => 3800000000, 'currency' => 'USD', 'countries' => ['CM', 'CG', 'CD', 'GA', 'AO'], 'layers' => ['ENE-HYD-CEEAC-01', 'ENE-RES-CEEAC-01'], 'members' => ['c.pinto@sig-ceeac.org', 'jp.mvondo@sig-ceeac.org']],
            ['code' => 'PRJ-FOR-CEEAC-01', 'title' => 'Programme Bassin du Congo et gouvernance forestiere', 'domain' => 'FOR', 'organisation' => 'COMIFAC', 'lead' => 't.eboumbou@sig-ceeac.org', 'status' => 'active', 'priority' => 'high', 'budget' => 280000000, 'currency' => 'USD', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'GQ'], 'layers' => ['FOR-DEN-CEEAC-01', 'FOR-PRO-CEEAC-01', 'FOR-DEF-CEEAC-01'], 'members' => ['p.assoumou@sig-ceeac.org', 'i.lubamba@sig-ceeac.org']],
            ['code' => 'PRJ-EAU-CEEAC-01', 'title' => 'Programme regional eau potable et assainissement', 'domain' => 'EAU', 'organisation' => 'CEEAC', 'lead' => 'l.ateba@sig-ceeac.org', 'status' => 'active', 'priority' => 'high', 'budget' => 450000000, 'currency' => 'USD', 'countries' => ['CM', 'CF', 'TD', 'CD', 'CG', 'BI'], 'layers' => ['EAU-BAS-CEEAC-01', 'EAU-FLV-CEEAC-01', 'EAU-ZHU-CEEAC-01'], 'members' => ['s.mahamat@sig-ceeac.org', 'af.nzeka@sig-ceeac.org']],
            ['code' => 'PRJ-EAU-LT-01', 'title' => 'Gestion integree des ressources en eau du Lac Tchad', 'domain' => 'EAU', 'organisation' => 'CEEAC', 'lead' => 's.mahamat@sig-ceeac.org', 'status' => 'active', 'priority' => 'critical', 'budget' => 120000000, 'currency' => 'USD', 'countries' => ['TD', 'CM'], 'layers' => ['EAU-LAC-TD-01'], 'members' => ['a.hassan@sig-ceeac.org', 'l.ateba@sig-ceeac.org']],
            ['code' => 'PRJ-SIG-CEEAC-01', 'title' => 'Infrastructure regionale de donnees geospatiales SIG-CEEAC', 'domain' => 'ADM', 'organisation' => 'INC', 'lead' => 'r.nkeng@sig-ceeac.org', 'status' => 'active', 'priority' => 'critical', 'budget' => 8500000, 'currency' => 'EUR', 'countries' => ['AO', 'BI', 'CM', 'CF', 'CG', 'CD', 'GA', 'GQ', 'RW', 'ST', 'TD'], 'layers' => ['ADM-LIM-CEEAC-01', 'ADM-CAP-CEEAC-01'], 'members' => ['e.nguema@sig-ceeac.org', 'mc.tsafack@sig-ceeac.org', 'j.lukasa@sig-ceeac.org']],
            ['code' => 'PRJ-CLI-CEEAC-01', 'title' => 'Observatoire regional climat et risques naturels', 'domain' => 'CLI', 'organisation' => 'CEEAC', 'lead' => 'i.lubamba@sig-ceeac.org', 'status' => 'on_hold', 'priority' => 'high', 'budget' => 34000000, 'currency' => 'USD', 'countries' => ['CM', 'CF', 'CG', 'CD', 'TD', 'GA'], 'layers' => ['ENV-INO-CEEAC-01', 'ENV-RIS-CEEAC-01', 'CLI-OBS-CEEAC-01'], 'members' => ['l.ateba@sig-ceeac.org', 'r.uwamahoro@sig-ceeac.org']],
            ['code' => 'PRJ-SAN-CEEAC-01', 'title' => 'Cartographie des zones a risque epidemique', 'domain' => 'SAN', 'organisation' => 'PNUD', 'lead' => 'r.uwamahoro@sig-ceeac.org', 'status' => 'active', 'priority' => 'high', 'budget' => 24500000, 'currency' => 'USD', 'countries' => ['CM', 'CD', 'CG', 'CF', 'GA'], 'layers' => ['SAN-INF-CEEAC-01', 'DEM-POP-CEEAC-01'], 'members' => ['c.ntumba@sig-ceeac.org', 'p.assoumou@sig-ceeac.org']],
            ['code' => 'PRJ-AGR-CEEAC-01', 'title' => 'Securite alimentaire et bassins de production', 'domain' => 'AGR', 'organisation' => 'FAO', 'lead' => 'af.nzeka@sig-ceeac.org', 'status' => 'active', 'priority' => 'medium', 'budget' => 78000000, 'currency' => 'USD', 'countries' => ['CM', 'CF', 'CG', 'CD', 'TD', 'BI', 'RW'], 'layers' => ['AGR-CUL-CEEAC-01'], 'members' => ['mc.tsafack@sig-ceeac.org', 'a.hassan@sig-ceeac.org']],
            ['code' => 'PRJ-BIO-CEEAC-01', 'title' => 'Paysages transfrontaliers et biodiversite', 'domain' => 'BIO', 'organisation' => 'ANPN', 'lead' => 'p.assoumou@sig-ceeac.org', 'status' => 'completed', 'priority' => 'high', 'budget' => 18500000, 'currency' => 'USD', 'countries' => ['CM', 'CF', 'CG', 'GA', 'GQ', 'RW'], 'layers' => ['FOR-PRO-CEEAC-01', 'BIO-HAB-CEEAC-01'], 'members' => ['t.eboumbou@sig-ceeac.org', 'd.nguema@sig-ceeac.org']],
            ['code' => 'PRJ-ADM-CEEAC-01', 'title' => 'Harmonisation des referentiels geodesiques des Etats membres', 'domain' => 'ADM', 'organisation' => 'INC', 'lead' => 'e.nguema@sig-ceeac.org', 'status' => 'active', 'priority' => 'high', 'budget' => 6200000, 'currency' => 'EUR', 'countries' => ['AO', 'CM', 'CG', 'CD', 'GA', 'TD'], 'layers' => ['ADM-LIM-CEEAC-01'], 'members' => ['r.nkeng@sig-ceeac.org', 'pc.moungounga@sig-ceeac.org']],
            ['code' => 'PRJ-GOV-CEEAC-01', 'title' => 'Integration economique et postes frontieres', 'domain' => 'ECO', 'organisation' => 'CEEAC', 'lead' => 'p.nzambi@sig-ceeac.org', 'status' => 'draft', 'priority' => 'medium', 'budget' => 32000000, 'currency' => 'USD', 'countries' => ['AO', 'BI', 'CM', 'CF', 'CG', 'CD', 'GA', 'GQ', 'RW', 'ST', 'TD'], 'layers' => ['ADM-LIM-CEEAC-01', 'TRN-COR-CEEAC-01'], 'members' => ['o.abbo@sig-ceeac.org']],
        ];

        foreach ($projects as $index => $project) {
            DB::table('projects')->updateOrInsert(
                ['code' => $project['code']],
                [
                    'lead_user_id' => $userIds[$project['lead']] ?? null,
                    'organisation_id' => $organisationIds[$project['organisation']] ?? null,
                    'domain_id' => $domainIds[$project['domain']] ?? null,
                    'code' => $project['code'],
                    'title' => $project['title'],
                    'description' => $this->descriptionFor($project['title']),
                    'objectives' => json_encode($this->objectivesFor($project['title']), JSON_UNESCAPED_UNICODE),
                    'status' => $project['status'],
                    'priority' => $project['priority'],
                    'start_date' => now()->subMonths(24 - $index)->toDateString(),
                    'end_date' => now()->addMonths(12 + $index)->toDateString(),
                    'budget' => $project['budget'],
                    'currency_code' => $project['currency'],
                    'is_public' => $project['status'] !== 'draft',
                    'progress_percent' => match ($project['status']) {
                        'completed' => 100,
                        'draft' => 10,
                        'on_hold' => 45,
                        default => 25 + ($index * 4),
                    },
                    'metadata' => json_encode(['countries' => $project['countries'], 'seed' => 'demo']),
                    'updated_at' => now(),
                    'created_at' => now()->subMonths(8),
                ]
            );

            $projectId = DB::table('projects')->where('code', $project['code'])->value('id');
            if (! $projectId) {
                continue;
            }

            DB::table('project_country')->where('project_id', $projectId)->delete();
            foreach ($project['countries'] as $countryIso) {
                if (isset($countryIds[$countryIso])) {
                    DB::table('project_country')->insertOrIgnore([
                        'project_id' => $projectId,
                        'country_id' => $countryIds[$countryIso],
                    ]);
                }
            }

            DB::table('project_layer')->where('project_id', $projectId)->delete();
            foreach ($project['layers'] as $layerCode) {
                if (isset($layerIds[$layerCode])) {
                    DB::table('project_layer')->insertOrIgnore([
                        'project_id' => $projectId,
                        'sig_layer_id' => $layerIds[$layerCode],
                    ]);
                }
            }

            DB::table('project_members')->where('project_id', $projectId)->delete();
            $memberEmails = array_unique(array_merge([$project['lead']], $project['members']));
            foreach ($memberEmails as $memberEmail) {
                if (isset($userIds[$memberEmail])) {
                    DB::table('project_members')->insertOrIgnore([
                        'project_id' => $projectId,
                        'user_id' => $userIds[$memberEmail],
                        'role' => $memberEmail === $project['lead'] ? 'lead' : 'member',
                        'joined_at' => now()->subMonths(5),
                        'created_at' => now()->subMonths(5),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    private function descriptionFor(string $title): string
    {
        return "{$title} est un projet de demonstration institutionnel structure pour alimenter vues liste/detail, tableau de bord, rapports et croisements avec couches et pays.";
    }

    private function objectivesFor(string $title): array
    {
        return [
            "Structurer la gouvernance et le pilotage de {$title}.",
            'Fournir des indicateurs de suivi coherents et exploitables.',
            'Relier actions terrain, couches SIG et reporting regional.',
        ];
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectsSeeder extends Seeder
{
    public function run(): void
    {
        $now      = now();
        $orgs     = DB::table('organisations')->pluck('id', 'acronym');
        $countries = DB::table('countries')->pluck('id', 'iso2');
        $users    = DB::table('users')->pluck('id', 'email');
        $layers   = DB::table('sig_layers')->pluck('id', 'code');

        /*
         * Projets régionaux réalistes CEEAC
         * Budgets en USD, géo-couvrant 1 à 11 pays membres
         */
        $projects = [
            // ── INFRASTRUCTURES & TRANSPORT ───────────────────────────────
            [
                'code'        => 'PRJ-TRN-001',
                'title'       => 'Programme d\'Appui aux Infrastructures Régionales d\'Afrique Centrale III (PAIRAC III)',
                'title_en'    => 'Support Programme for Regional Infrastructure in Central Africa III',
                'description' => 'Troisième phase du programme phare de la CEEAC pour le développement des infrastructures régionales. Couvre réhabilitation de corridors routiers (Douala–N\'Djaména, Brazzaville–Bangui, Libreville–Yaoundé), modernisation de ports (Douala, Libreville, Pointe-Noire), et développement aéroportuaire (Kinshasa NDjili). Budget total : 1,2 milliards USD sur 5 ans.',
                'status'      => 'active',
                'type'        => 'infrastructure',
                'priority'    => 'high',
                'budget_usd'  => 1_200_000_000,
                'funded_by'   => 'BAD (40%), BM (30%), CEEAC (15%), États membres (15%)',
                'start_date'  => '2022-01-01',
                'end_date'    => '2027-12-31',
                'progress'    => 34,
                'lead_org'    => 'CEEAC',
                'manager'     => 'e.nguema@sig-ceeac.org',
                'countries'   => ['CM', 'CG', 'CF', 'TD', 'GA', 'CD'],
                'layer_codes' => ['TRN-ROU-001', 'TRN-COR-001', 'TRN-MAR-001', 'TRN-AIR-001'],
            ],
            [
                'code'        => 'PRJ-TRN-002',
                'title'       => 'Plan Directeur Consensuel des Transports d\'Afrique Centrale — Phase IV (PDCT-AC IV)',
                'title_en'    => 'Consensual Transport Master Plan for Central Africa — Phase IV',
                'description' => 'Quatrième phase du PDCT-AC portant sur la planification et la mise en œuvre des liaisons de transport multimodal entre les États membres. Inclut études de faisabilité ferroviaire (Brazzaville–Bangui–Yaoundé), harmonisation des politiques de transport, et création d\'une autorité régionale de transport.',
                'status'      => 'planning',
                'type'        => 'planning',
                'priority'    => 'high',
                'budget_usd'  => 45_000_000,
                'funded_by'   => 'CEEAC (50%), AFD (30%), UE (20%)',
                'start_date'  => '2024-07-01',
                'end_date'    => '2030-06-30',
                'progress'    => 8,
                'lead_org'    => 'CEEAC',
                'manager'     => 'jp.mvondo@sig-ceeac.org',
                'countries'   => ['CM', 'CG', 'CF', 'TD', 'GA', 'CD', 'AO', 'GQ', 'BI', 'RW'],
                'layer_codes' => ['TRN-ROU-001', 'TRN-COR-001', 'TRN-FER-001'],
            ],

            // ── ÉNERGIE ────────────────────────────────────────────────────
            [
                'code'        => 'PRJ-ENE-001',
                'title'       => 'Pool Énergétique d\'Afrique Centrale — Interconnexion des Réseaux Électriques',
                'title_en'    => 'Central Africa Power Pool — Electrical Grid Interconnection',
                'description' => 'Programme stratégique d\'interconnexion des réseaux électriques nationaux de l\'Afrique centrale dans le cadre du PEAC. Comprend : construction de lignes HTB (Inga–Kinshasa–Brazzaville, Yaoundé–Libreville), modernisation des centrales hydroélectriques existantes (Inga I&II, Lom Pangar, Grand Poubara), et développement de l\'énergie solaire dans les zones isolées.',
                'status'      => 'active',
                'type'        => 'energy',
                'priority'    => 'critical',
                'budget_usd'  => 3_800_000_000,
                'funded_by'   => 'BM (35%), BAD (25%), Gouvernements (20%), Investisseurs privés (20%)',
                'start_date'  => '2021-01-01',
                'end_date'    => '2030-12-31',
                'progress'    => 22,
                'lead_org'    => 'CEEAC',
                'manager'     => 'a.kabongo@sig-ceeac.org',
                'countries'   => ['CM', 'CG', 'CD', 'GA', 'CF'],
                'layer_codes' => ['ENE-HYD-001', 'ENE-RES-001', 'ENE-HYD-002'],
            ],

            // ── FORÊTS & ENVIRONNEMENT ─────────────────────────────────────
            [
                'code'        => 'PRJ-FOR-001',
                'title'       => 'Programme des Forêts du Bassin du Congo (PFBC) — Phase V',
                'title_en'    => 'Congo Basin Forest Partnership — Phase V',
                'description' => 'Cinquième phase du partenariat international pour la conservation et la gestion durable des forêts du Bassin du Congo. Axe 1 : surveillance satellitaire de la déforestation (SPOT, Sentinel-2, Landsat). Axe 2 : REDD+ et marchés carbone. Axe 3 : corridors de biodiversité transfrontaliers. Axe 4 : communautés forestières et droits fonciers.',
                'status'      => 'active',
                'type'        => 'environment',
                'priority'    => 'high',
                'budget_usd'  => 280_000_000,
                'funded_by'   => 'UE (35%), USAID (25%), AFD (15%), CEEAC (10%), Autres (15%)',
                'start_date'  => '2022-06-01',
                'end_date'    => '2027-05-31',
                'progress'    => 45,
                'lead_org'    => 'COMIFAC',
                'manager'     => 't.eboumbou@sig-ceeac.org',
                'countries'   => ['CM', 'CG', 'CD', 'GA', 'CF', 'GQ'],
                'layer_codes' => ['FOR-DEN-001', 'FOR-PRO-001', 'FOR-DEF-001', 'FOR-RED-001', 'ENV-INO-001'],
            ],
            [
                'code'        => 'PRJ-FOR-002',
                'title'       => 'Gestion Transfrontalière du Trinational Sangha (TNS)',
                'title_en'    => 'Transboundary Management of the Sangha Trinational (TNS)',
                'description' => 'Programme de gestion transfrontalière du Trinational Sangha, site du Patrimoine Mondial UNESCO couvrant 7 460 km² à la frontière Cameroun–RCA–Congo. Activités : surveillance patrouilles anti-braconnage, suivi des populations de gorilles et éléphants, éco-tourisme communautaire, renforcement des capacités des gestionnaires.',
                'status'      => 'active',
                'type'        => 'environment',
                'priority'    => 'high',
                'budget_usd'  => 18_500_000,
                'funded_by'   => 'UNESCO (30%), WWF (25%), AFD (25%), États membres (20%)',
                'start_date'  => '2020-01-01',
                'end_date'    => '2025-12-31',
                'progress'    => 72,
                'lead_org'    => 'COMIFAC',
                'manager'     => 'p.assoumou@sig-ceeac.org',
                'countries'   => ['CM', 'CG', 'CF'],
                'layer_codes' => ['FOR-PRO-001', 'FOR-DEN-001', 'ENV-INO-001'],
            ],

            // ── EAU & HYDROLOGIE ───────────────────────────────────────────
            [
                'code'        => 'PRJ-EAU-001',
                'title'       => 'Programme Eau et Assainissement en Afrique Centrale (PEAU-AC)',
                'title_en'    => 'Water and Sanitation Programme in Central Africa',
                'description' => 'Programme régional d\'amélioration de l\'accès à l\'eau potable et à l\'assainissement dans les zones rurales et péri-urbaines des États membres de la CEEAC. Objectif : augmenter le taux d\'accès à l\'eau potable de 58 % à 75 % d\'ici 2028. Construction de 12 000 points d\'eau, 8 500 latrines améliorées, renforcement des régies communales.',
                'status'      => 'active',
                'type'        => 'water',
                'priority'    => 'high',
                'budget_usd'  => 450_000_000,
                'funded_by'   => 'BAD (40%), PNUD (20%), BM (25%), CEEAC (15%)',
                'start_date'  => '2021-01-01',
                'end_date'    => '2028-12-31',
                'progress'    => 38,
                'lead_org'    => 'CEEAC',
                'manager'     => 'l.ateba@sig-ceeac.org',
                'countries'   => ['CM', 'CF', 'TD', 'CD', 'CG', 'BI'],
                'layer_codes' => ['EAU-BAS-001', 'EAU-FLV-001', 'EAU-ZHU-001'],
            ],
            [
                'code'        => 'PRJ-EAU-002',
                'title'       => 'Gestion Intégrée des Ressources en Eau du Bassin du Lac Tchad (GIRE-BLT)',
                'title_en'    => 'Integrated Water Resources Management of the Lake Chad Basin',
                'description' => 'Programme de gestion intégrée des ressources en eau du Bassin du Lac Tchad, géré par la CBLT avec appui GEF/FEM. Activités clés : monitoring hydrologique par satellite, recharge artificielle de la nappe phréatique, gestion des conflits entre usagers (éleveurs, agriculteurs, pêcheurs), protocole de partage de l\'eau entre États riverains.',
                'status'      => 'active',
                'type'        => 'water',
                'priority'    => 'critical',
                'budget_usd'  => 120_000_000,
                'funded_by'   => 'GEF/FEM (40%), AFD (30%), CBLT (15%), États riverains (15%)',
                'start_date'  => '2019-01-01',
                'end_date'    => '2025-12-31',
                'progress'    => 68,
                'lead_org'    => 'CEEAC',
                'manager'     => 's.mahamat@sig-ceeac.org',
                'countries'   => ['TD', 'CM'],
                'layer_codes' => ['EAU-LAC-001', 'EAU-BAS-001', 'EAU-ZHU-001'],
            ],

            // ── DONNÉES & SIG ──────────────────────────────────────────────
            [
                'code'        => 'PRJ-SIG-001',
                'title'       => 'DataLake SIG-CEEAC — Infrastructure Centrale de Données Géospatiales',
                'title_en'    => 'GIS-ECCAS DataLake — Central Geospatial Data Infrastructure',
                'description' => 'Projet de mise en place d\'une infrastructure DataLake régionale pour la centralisation, le stockage et la mise à disposition des données géospatiales des 11 États membres. Composantes : serveurs PostgreSQL/PostGIS haute disponibilité, GeoServer cluster, portail OpenAPI, outils ETL pour l\'ingestion de données hétérogènes, formation des administrateurs nationaux.',
                'status'      => 'active',
                'type'        => 'technology',
                'priority'    => 'critical',
                'budget_usd'  => 8_500_000,
                'funded_by'   => 'UE (60%), CEEAC (25%), AFD (15%)',
                'start_date'  => '2023-01-01',
                'end_date'    => '2026-12-31',
                'progress'    => 42,
                'lead_org'    => 'INC',
                'manager'     => 'r.nkeng@sig-ceeac.org',
                'countries'   => ['CM', 'GA', 'CG', 'CD', 'CF', 'TD', 'AO', 'GQ', 'BI', 'RW', 'ST'],
                'layer_codes' => ['ADM-LIM-001', 'ADM-LIM-002', 'ADM-CAP-001'],
            ],
            [
                'code'        => 'PRJ-SIG-002',
                'title'       => 'Harmonisation des Référentiels Géodésiques des États Membres CEEAC',
                'title_en'    => 'Harmonization of Geodetic Reference Frames of ECCAS Member States',
                'description' => 'Projet technique visant à harmoniser les systèmes de référence géodésique utilisés par les 11 États membres de la CEEAC. Établissement d\'un réseau de stations GNSS permanentes (CORS), migration vers ITRF2020/WGS84, formation des géomètres nationaux, publication des paramètres de transformation officiels.',
                'status'      => 'active',
                'type'        => 'technology',
                'priority'    => 'high',
                'budget_usd'  => 6_200_000,
                'funded_by'   => 'CEEAC (40%), BM (35%), IGN France (25%)',
                'start_date'  => '2022-09-01',
                'end_date'    => '2026-08-31',
                'progress'    => 56,
                'lead_org'    => 'INC',
                'manager'     => 'e.nguema@sig-ceeac.org',
                'countries'   => ['CM', 'GA', 'CG', 'CD', 'TD', 'AO'],
                'layer_codes' => ['TOPO-MNT-001'],
            ],

            // ── AGRICULTURE & SÉCURITÉ ALIMENTAIRE ────────────────────────
            [
                'code'        => 'PRJ-AGR-001',
                'title'       => 'Programme Régional d\'Appui à la Sécurité Alimentaire en Afrique Centrale (PRASAC III)',
                'title_en'    => 'Regional Support Programme for Food Security in Central Africa III',
                'description' => 'Programme PRASAC III focalisé sur l\'augmentation de la production agricole, la résilience des systèmes alimentaires face au changement climatique, et la réduction des pertes post-récolte. Activités : diffusion des technologies agricoles améliorées, aménagement de périmètres irrigués, développement des systèmes d\'information agricole (SISA).',
                'status'      => 'active',
                'type'        => 'agriculture',
                'priority'    => 'high',
                'budget_usd'  => 78_000_000,
                'funded_by'   => 'UE (45%), FAO (25%), CEEAC (15%), États membres (15%)',
                'start_date'  => '2021-07-01',
                'end_date'    => '2026-06-30',
                'progress'    => 52,
                'lead_org'    => 'FAO',
                'manager'     => 'af.nzeka@sig-ceeac.org',
                'countries'   => ['CM', 'CF', 'TD', 'CG', 'CD'],
                'layer_codes' => ['AGR-CUL-001', 'EAU-ZHU-001'],
            ],

            // ── SANTÉ ─────────────────────────────────────────────────────
            [
                'code'        => 'PRJ-SAN-001',
                'title'       => 'Cartographie des Zones à Risque Épidémique en Afrique Centrale',
                'title_en'    => 'Mapping of Epidemic Risk Areas in Central Africa',
                'description' => 'Projet de développement d\'un système de veille sanitaire géoréférencée pour la détection précoce et la réponse rapide aux épidémies en Afrique centrale (Ebola, choléra, mpox, paludisme). Intégration de données de santé avec les données SIG : voies de propagation, accès aux soins, stocks de vaccins, postes frontières.',
                'status'      => 'active',
                'type'        => 'health',
                'priority'    => 'high',
                'budget_usd'  => 24_500_000,
                'funded_by'   => 'OMS (40%), PNUD (30%), UE (20%), CEEAC (10%)',
                'start_date'  => '2022-03-01',
                'end_date'    => '2025-02-28',
                'progress'    => 78,
                'lead_org'    => 'PNUD/UNDP',
                'manager'     => 'r.uwamahoro@sig-ceeac.org',
                'countries'   => ['CM', 'CD', 'CG', 'CF', 'GA'],
                'layer_codes' => ['SAN-INF-001', 'DEM-POP-001', 'ADM-LIM-001'],
            ],

            // ── MINES & RESSOURCES ─────────────────────────────────────────
            [
                'code'        => 'PRJ-MIN-001',
                'title'       => 'Cadre de Gouvernance Minière Régionale en Afrique Centrale',
                'title_en'    => 'Regional Mining Governance Framework for Central Africa',
                'description' => 'Projet d\'harmonisation des codes miniers et de renforcement de la transparence dans le secteur extractif des États membres de la CEEAC. Inclut : développement d\'un cadastre minier régional interopérable (CAMI-RDC, SGM-Cameroun, DGM-Congo), adhésion à l\'Initiative pour la Transparence dans les Industries Extractives (ITIE), cartographie des conflits ressources-populations.',
                'status'      => 'planning',
                'type'        => 'governance',
                'priority'    => 'medium',
                'budget_usd'  => 14_000_000,
                'funded_by'   => 'BM (50%), AFD (30%), CEEAC (20%)',
                'start_date'  => '2024-01-01',
                'end_date'    => '2028-12-31',
                'progress'    => 12,
                'lead_org'    => 'CEEAC',
                'manager'     => 'p.nzambi@sig-ceeac.org',
                'countries'   => ['CD', 'AO', 'CM', 'CG', 'CF', 'GQ'],
                'layer_codes' => ['MIN-HYD-001', 'MIN-GIS-001', 'MIN-PER-001', 'MIN-HYD-002'],
            ],

            // ── CHANGEMENT CLIMATIQUE ──────────────────────────────────────
            [
                'code'        => 'PRJ-ENV-001',
                'title'       => 'Initiative Afrique Centrale Verte — Adaptation au Changement Climatique',
                'title_en'    => 'Green Central Africa Initiative — Climate Change Adaptation',
                'description' => 'Initiative régionale visant à renforcer la résilience des écosystèmes et des populations face au changement climatique. Composantes : restauration de 2 millions ha de terres dégradées (AFR100), développement de l\'agroforesterie, protection des zones humides stratégiques, diffusion des énergies renouvelables rurales. Contribution aux NDC des États membres.',
                'status'      => 'active',
                'type'        => 'environment',
                'priority'    => 'critical',
                'budget_usd'  => 165_000_000,
                'funded_by'   => 'FVC (50%), GEF (20%), AFD (15%), BM (10%), CEEAC (5%)',
                'start_date'  => '2022-01-01',
                'end_date'    => '2030-12-31',
                'progress'    => 28,
                'lead_org'    => 'CEEAC',
                'manager'     => 'i.lubamba@sig-ceeac.org',
                'countries'   => ['CM', 'CG', 'CF', 'TD', 'CD', 'GA', 'BI'],
                'layer_codes' => ['ENV-INO-001', 'ENV-RIS-001', 'FOR-DEN-001', 'EAU-ZHU-001'],
            ],

            // ── GOUVERNANCE & INTÉGRATION ──────────────────────────────────
            [
                'code'        => 'PRJ-GOV-001',
                'title'       => 'Renforcement Institutionnel des Organisations de Géomatique d\'Afrique Centrale',
                'title_en'    => 'Institutional Strengthening of Geomatics Organizations in Central Africa',
                'description' => 'Projet de renforcement des capacités des instituts géographiques nationaux (IGN) membres de la CEEAC. Activités : acquisition d\'équipements de mesure GPS/GNSS, logiciels SIG (QGIS, ArcGIS), formations spécialisées (géodésie, télédétection, cartographie numérique), échanges de bonnes pratiques inter-IGN, missions d\'appui technique de l\'IGN France.',
                'status'      => 'completed',
                'type'        => 'capacity_building',
                'priority'    => 'high',
                'budget_usd'  => 9_800_000,
                'funded_by'   => 'AFD (60%), CEEAC (25%), IGN France (15%)',
                'start_date'  => '2020-01-01',
                'end_date'    => '2023-12-31',
                'progress'    => 100,
                'lead_org'    => 'INC',
                'manager'     => 'e.nguema@sig-ceeac.org',
                'countries'   => ['CM', 'GA', 'CG', 'CD', 'CF', 'TD', 'GQ', 'BI', 'RW'],
                'layer_codes' => [],
            ],
            [
                'code'        => 'PRJ-GOV-002',
                'title'       => 'Appui à l\'Intégration Économique Régionale — Protocole CEEAC 2025',
                'title_en'    => 'Support for Regional Economic Integration — ECCAS Protocol 2025',
                'description' => 'Programme d\'appui à la mise en œuvre du Protocole d\'intégration économique de la CEEAC incluant la libre circulation des personnes et biens, l\'harmonisation des droits de douane, le marché commun régional. Composante SIG : cartographie des postes frontières, corridors commerciaux, données économiques géoréférencées.',
                'status'      => 'active',
                'type'        => 'governance',
                'priority'    => 'high',
                'budget_usd'  => 32_000_000,
                'funded_by'   => 'UE (50%), BAD (30%), CEEAC (20%)',
                'start_date'  => '2023-06-01',
                'end_date'    => '2028-05-31',
                'progress'    => 18,
                'lead_org'    => 'CEEAC',
                'manager'     => 'o.abbo@sig-ceeac.org',
                'countries'   => ['CM', 'GA', 'CG', 'CD', 'CF', 'TD', 'AO', 'GQ', 'BI', 'RW', 'ST'],
                'layer_codes' => ['ADM-LIM-001', 'ADM-CAP-001', 'TRN-ROU-001'],
            ],
        ];

        foreach ($projects as $p) {
            $leadOrgId = $orgs[$p['lead_org']] ?? null;
            $managerId = $users[$p['manager']] ?? null;

            $projectId = DB::table('projects')->where('code', $p['code'])->value('id');

            if (! $projectId) {
                $projectId = DB::table('projects')->insertGetId([
                    'code'         => $p['code'],
                    'title'        => $p['title'],
                    'title_en'     => $p['title_en'] ?? null,
                    'description'  => $p['description'],
                    'status'       => $p['status'],
                    'type'         => $p['type'],
                    'priority'     => $p['priority'],
                    'budget_usd'   => $p['budget_usd'],
                    'funded_by'    => $p['funded_by'],
                    'start_date'   => $p['start_date'],
                    'end_date'     => $p['end_date'],
                    'progress'     => $p['progress'],
                    'lead_org_id'  => $leadOrgId,
                    'manager_id'   => $managerId,
                    'is_active'    => true,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
            } else {
                DB::table('projects')->where('id', $projectId)->update([
                    'title'        => $p['title'],
                    'title_en'     => $p['title_en'] ?? null,
                    'description'  => $p['description'],
                    'status'       => $p['status'],
                    'type'         => $p['type'],
                    'priority'     => $p['priority'],
                    'budget_usd'   => $p['budget_usd'],
                    'funded_by'    => $p['funded_by'],
                    'start_date'   => $p['start_date'],
                    'end_date'     => $p['end_date'],
                    'progress'     => $p['progress'],
                    'lead_org_id'  => $leadOrgId,
                    'manager_id'   => $managerId,
                    'updated_at'   => $now,
                ]);
            }

            // ── Pays associés (pivot project_country) ────────────────────
            DB::table('project_country')->where('project_id', $projectId)->delete();
            foreach ($p['countries'] as $iso) {
                $countryId = $countries[$iso] ?? null;
                if ($countryId) {
                    DB::table('project_country')->insertOrIgnore([
                        'project_id' => $projectId,
                        'country_id' => $countryId,
                    ]);
                }
            }

            // ── Couches associées (pivot project_layer) ──────────────────
            DB::table('project_layer')->where('project_id', $projectId)->delete();
            foreach ($p['layer_codes'] as $layerCode) {
                $layerId = $layers[$layerCode] ?? null;
                if ($layerId) {
                    DB::table('project_layer')->insertOrIgnore([
                        'project_id' => $projectId,
                        'layer_id'   => $layerId,
                    ]);
                }
            }

            // ── Membres de l\'équipe projet (pivot project_user) ─────────
            // On assigne manager + quelques contributeurs réalistes selon le type
            $memberEmails = [$p['manager']];
            $extraMembers = match ($p['type']) {
                'infrastructure'   => ['jp.mvondo@sig-ceeac.org', 'a.kabongo@sig-ceeac.org'],
                'environment'      => ['t.eboumbou@sig-ceeac.org', 'i.lubamba@sig-ceeac.org', 'p.assoumou@sig-ceeac.org'],
                'water'            => ['l.ateba@sig-ceeac.org', 's.mahamat@sig-ceeac.org'],
                'energy'           => ['a.kabongo@sig-ceeac.org', 'c.pinto@sig-ceeac.org'],
                'technology'       => ['r.nkeng@sig-ceeac.org', 'pc.moungounga@sig-ceeac.org', 'm.sita@sig-ceeac.org'],
                'agriculture'      => ['af.nzeka@sig-ceeac.org', 'mc.tsafack@sig-ceeac.org'],
                'health'           => ['r.uwamahoro@sig-ceeac.org', 'c.ntumba@sig-ceeac.org'],
                'capacity_building'=> ['e.nguema@sig-ceeac.org', 'd.nguema@sig-ceeac.org'],
                default            => ['r.nkeng@sig-ceeac.org'],
            };
            $memberEmails = array_unique(array_merge($memberEmails, $extraMembers));

            DB::table('project_user')->where('project_id', $projectId)->delete();
            foreach ($memberEmails as $email) {
                $userId = $users[$email] ?? null;
                if ($userId) {
                    DB::table('project_user')->insertOrIgnore([
                        'project_id' => $projectId,
                        'user_id'    => $userId,
                    ]);
                }
            }
        }

        $this->command->info(count($projects) . ' projets créés avec pays, couches et membres associés.');
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayerCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Récupérer les IDs des domaines par code
        $domains = DB::table('thematic_domains')->pluck('id', 'code');

        $categories = [
            // ── TRANSPORT ─────────────────────────────────────────────────
            ['domain' => 'TRN', 'code' => 'TRN-ROU', 'name' => 'Réseau routier',           'name_en' => 'Road Network',          'icon' => 'bi-signpost-split', 'sort' => 1],
            ['domain' => 'TRN', 'code' => 'TRN-FER', 'name' => 'Chemins de fer',            'name_en' => 'Railways',              'icon' => 'bi-train-front',    'sort' => 2],
            ['domain' => 'TRN', 'code' => 'TRN-AIR', 'name' => 'Transport aérien',          'name_en' => 'Air Transport',         'icon' => 'bi-airplane',       'sort' => 3],
            ['domain' => 'TRN', 'code' => 'TRN-MAR', 'name' => 'Transport fluvial & maritime','name_en' => 'Maritime & River',    'icon' => 'bi-anchor',         'sort' => 4],
            ['domain' => 'TRN', 'code' => 'TRN-COR', 'name' => 'Corridors régionaux',       'name_en' => 'Regional Corridors',   'icon' => 'bi-arrow-left-right','sort' => 5],

            // ── INFRASTRUCTURES ───────────────────────────────────────────
            ['domain' => 'INF', 'code' => 'INF-ENE', 'name' => 'Infrastructures énergétiques','name_en' => 'Energy Infrastructure','icon' => 'bi-lightning-charge','sort' => 1],
            ['domain' => 'INF', 'code' => 'INF-EAU', 'name' => 'Eau & assainissement',      'name_en' => 'Water & Sanitation',    'icon' => 'bi-droplet',        'sort' => 2],
            ['domain' => 'INF', 'code' => 'INF-BAT', 'name' => 'Bâtiments & équipements',   'name_en' => 'Buildings & Facilities','icon' => 'bi-buildings',      'sort' => 3],
            ['domain' => 'INF', 'code' => 'INF-TEL', 'name' => 'Télécommunications',        'name_en' => 'Telecommunications',   'icon' => 'bi-broadcast-pin',  'sort' => 4],

            // ── RESSOURCES EN EAU ─────────────────────────────────────────
            ['domain' => 'EAU', 'code' => 'EAU-FLV', 'name' => 'Fleuves & rivières',        'name_en' => 'Rivers & Streams',     'icon' => 'bi-water',          'sort' => 1],
            ['domain' => 'EAU', 'code' => 'EAU-LAC', 'name' => 'Lacs & plans d\'eau',       'name_en' => 'Lakes & Water Bodies', 'icon' => 'bi-tsunami',        'sort' => 2],
            ['domain' => 'EAU', 'code' => 'EAU-BAS', 'name' => 'Bassins versants',          'name_en' => 'Watersheds',           'icon' => 'bi-share',          'sort' => 3],
            ['domain' => 'EAU', 'code' => 'EAU-ZHU', 'name' => 'Zones humides',             'name_en' => 'Wetlands',             'icon' => 'bi-flower3',        'sort' => 4],
            ['domain' => 'EAU', 'code' => 'EAU-NAP', 'name' => 'Eaux souterraines',         'name_en' => 'Groundwater',          'icon' => 'bi-layers',         'sort' => 5],

            // ── FORÊTS ────────────────────────────────────────────────────
            ['domain' => 'FOR', 'code' => 'FOR-DEN', 'name' => 'Forêts denses',             'name_en' => 'Dense Forests',        'icon' => 'bi-tree-fill',      'sort' => 1],
            ['domain' => 'FOR', 'code' => 'FOR-DEG', 'name' => 'Forêts dégradées',          'name_en' => 'Degraded Forests',     'icon' => 'bi-tree',           'sort' => 2],
            ['domain' => 'FOR', 'code' => 'FOR-PRO', 'name' => 'Aires protégées',           'name_en' => 'Protected Areas',      'icon' => 'bi-shield-fill-check','sort' => 3],
            ['domain' => 'FOR', 'code' => 'FOR-RED', 'name' => 'Zones REDD+',               'name_en' => 'REDD+ Areas',          'icon' => 'bi-recycle',        'sort' => 4],
            ['domain' => 'FOR', 'code' => 'FOR-DEF', 'name' => 'Déforestation',             'name_en' => 'Deforestation',        'icon' => 'bi-exclamation-triangle','sort' => 5],

            // ── AGRICULTURE ───────────────────────────────────────────────
            ['domain' => 'AGR', 'code' => 'AGR-CUL', 'name' => 'Cultures & productions',   'name_en' => 'Crops & Production',   'icon' => 'bi-flower1',        'sort' => 1],
            ['domain' => 'AGR', 'code' => 'AGR-IRR', 'name' => 'Zones irriguées',           'name_en' => 'Irrigated Areas',      'icon' => 'bi-droplet-half',   'sort' => 2],
            ['domain' => 'AGR', 'code' => 'AGR-ELE', 'name' => 'Élevage & pâturages',       'name_en' => 'Livestock & Pastures', 'icon' => 'bi-bicycle',        'sort' => 3],
            ['domain' => 'AGR', 'code' => 'AGR-PEC', 'name' => 'Pêche & aquaculture',       'name_en' => 'Fishing & Aquaculture','icon' => 'bi-bug',            'sort' => 4],

            // ── MINES ─────────────────────────────────────────────────────
            ['domain' => 'MIN', 'code' => 'MIN-GIS', 'name' => 'Gisements & ressources',   'name_en' => 'Mineral Deposits',     'icon' => 'bi-gem',            'sort' => 1],
            ['domain' => 'MIN', 'code' => 'MIN-PER', 'name' => 'Permis & concessions',      'name_en' => 'Permits & Concessions','icon' => 'bi-file-earmark-check','sort' => 2],
            ['domain' => 'MIN', 'code' => 'MIN-ART', 'name' => 'Exploitation artisanale',   'name_en' => 'Artisanal Mining',     'icon' => 'bi-hammer',         'sort' => 3],
            ['domain' => 'MIN', 'code' => 'MIN-HYD', 'name' => 'Hydrocarbures',             'name_en' => 'Hydrocarbons',         'icon' => 'bi-droplet-fill',   'sort' => 4],

            // ── ÉNERGIE ───────────────────────────────────────────────────
            ['domain' => 'ENE', 'code' => 'ENE-HYD', 'name' => 'Hydroélectricité',          'name_en' => 'Hydroelectricity',     'icon' => 'bi-lightning-fill', 'sort' => 1],
            ['domain' => 'ENE', 'code' => 'ENE-SOL', 'name' => 'Énergie solaire',           'name_en' => 'Solar Energy',         'icon' => 'bi-sun-fill',       'sort' => 2],
            ['domain' => 'ENE', 'code' => 'ENE-RES', 'name' => 'Réseau de transport',       'name_en' => 'Transmission Grid',    'icon' => 'bi-diagram-3',      'sort' => 3],

            // ── DÉMOGRAPHIE ───────────────────────────────────────────────
            ['domain' => 'DEM', 'code' => 'DEM-POP', 'name' => 'Population & densité',      'name_en' => 'Population & Density', 'icon' => 'bi-people-fill',    'sort' => 1],
            ['domain' => 'DEM', 'code' => 'DEM-URB', 'name' => 'Zones urbaines',            'name_en' => 'Urban Areas',          'icon' => 'bi-buildings-fill', 'sort' => 2],
            ['domain' => 'DEM', 'code' => 'DEM-DEP', 'name' => 'Déplacements & réfugiés',   'name_en' => 'Displacement & Refugees','icon' => 'bi-person-walking','sort' => 3],

            // ── SANTÉ ─────────────────────────────────────────────────────
            ['domain' => 'SAN', 'code' => 'SAN-INF', 'name' => 'Infrastructures sanitaires','name_en' => 'Health Infrastructure', 'icon' => 'bi-hospital',      'sort' => 1],
            ['domain' => 'SAN', 'code' => 'SAN-EPI', 'name' => 'Épidémiologie',             'name_en' => 'Epidemiology',          'icon' => 'bi-virus',         'sort' => 2],

            // ── ADMINISTRATION ────────────────────────────────────────────
            ['domain' => 'ADM', 'code' => 'ADM-LIM', 'name' => 'Limites administratives',  'name_en' => 'Administrative Boundaries','icon' => 'bi-map',         'sort' => 1],
            ['domain' => 'ADM', 'code' => 'ADM-CAP', 'name' => 'Capitales & villes',        'name_en' => 'Capitals & Cities',    'icon' => 'bi-geo-alt-fill',   'sort' => 2],
            ['domain' => 'ADM', 'code' => 'ADM-SEC', 'name' => 'Sécurité & défense',        'name_en' => 'Security & Defense',   'icon' => 'bi-shield-fill',    'sort' => 3],

            // ── TOPOGRAPHIE ───────────────────────────────────────────────
            ['domain' => 'TOPO','code' => 'TOPO-MNT','name' => 'Modèle numérique de terrain','name_en' => 'Digital Elevation Model','icon' => 'bi-bar-chart-fill','sort' => 1],
            ['domain' => 'TOPO','code' => 'TOPO-CNI','name' => 'Courbes de niveau',          'name_en' => 'Contour Lines',        'icon' => 'bi-circle-half',    'sort' => 2],
            ['domain' => 'TOPO','code' => 'TOPO-GEO','name' => 'Géologie',                  'name_en' => 'Geology',              'icon' => 'bi-layers-half',    'sort' => 3],

            // ── ENVIRONNEMENT ─────────────────────────────────────────────
            ['domain' => 'ENV', 'code' => 'ENV-RIS', 'name' => 'Risques naturels',          'name_en' => 'Natural Hazards',      'icon' => 'bi-exclamation-octagon','sort' => 1],
            ['domain' => 'ENV', 'code' => 'ENV-INO', 'name' => 'Inondations',               'name_en' => 'Floods',               'icon' => 'bi-cloud-rain-heavy','sort' => 2],
            ['domain' => 'ENV', 'code' => 'ENV-ERO', 'name' => 'Érosion & dégradation',     'name_en' => 'Erosion & Degradation','icon' => 'bi-bandaid',        'sort' => 3],

            // ── CLIMAT ────────────────────────────────────────────────────
            ['domain' => 'CLI', 'code' => 'CLI-PLV', 'name' => 'Pluviométrie',              'name_en' => 'Rainfall',             'icon' => 'bi-cloud-drizzle',  'sort' => 1],
            ['domain' => 'CLI', 'code' => 'CLI-SEC', 'name' => 'Sécheresse',                'name_en' => 'Drought',              'icon' => 'bi-sun',            'sort' => 2],
            ['domain' => 'CLI', 'code' => 'CLI-OBS', 'name' => 'Observations météo',        'name_en' => 'Meteorological Data',  'icon' => 'bi-cloud-sun',      'sort' => 3],

            // ── BIODIVERSITÉ ──────────────────────────────────────────────
            ['domain' => 'BIO', 'code' => 'BIO-FAU', 'name' => 'Faune sauvage',             'name_en' => 'Wildlife',             'icon' => 'bi-bug-fill',       'sort' => 1],
            ['domain' => 'BIO', 'code' => 'BIO-HAB', 'name' => 'Habitats naturels',         'name_en' => 'Natural Habitats',     'icon' => 'bi-flower2',        'sort' => 2],

            // ── OCÉANS & CÔTES ────────────────────────────────────────────
            ['domain' => 'OCD', 'code' => 'OCD-ZEE', 'name' => 'Zones économiques exclusives','name_en' => 'Exclusive Economic Zones','icon' => 'bi-water',     'sort' => 1],
            ['domain' => 'OCD', 'code' => 'OCD-POR', 'name' => 'Ports & installations',     'name_en' => 'Ports & Facilities',   'icon' => 'bi-anchor',         'sort' => 2],
        ];

        foreach ($categories as $cat) {
            $domainId = $domains[$cat['domain']] ?? null;
            if (! $domainId) continue;

            DB::table('layer_categories')->updateOrInsert(
                ['code' => $cat['code']],
                [
                    'domain_id'   => $domainId,
                    'parent_id'   => null,
                    'code'        => $cat['code'],
                    'name'        => $cat['name'],
                    'name_en'     => $cat['name_en'],
                    'description' => null,
                    'icon'        => $cat['icon'],
                    'sort_order'  => $cat['sort'],
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]
            );
        }

        $this->command->info(count($categories) . ' catégories de couches créées.');
    }
}

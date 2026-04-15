<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SigLayersSeeder extends Seeder
{
    public function run(): void
    {
        $now  = now();
        $cats = DB::table('layer_categories')->pluck('id', 'code');
        $orgs = DB::table('organisations')->pluck('id', 'acronym');
        $crs  = DB::table('coordinate_reference_systems')->pluck('id', 'code');
        $sens = DB::table('sensitivity_levels')->orderBy('access_level')->pluck('id', 'code');
        $adminUser = DB::table('users')->where('email', 'admin@sig-ceeac.org')->first();
        $rodUser   = DB::table('users')->where('email', 'r.nkeng@sig-ceeac.org')->first();
        $ownerId   = $adminUser?->id ?? $rodUser?->id ?? 1;

        $crs4326 = $crs['EPSG:4326'] ?? null;
        $sensPublic     = $sens['PUB'] ?? (collect($sens)->first());
        $sensRestricted = $sens['RES'] ?? (collect($sens)->skip(1)->first());
        $sensConfid     = $sens['CON'] ?? (collect($sens)->skip(2)->first());

        $layers = [
            // ══════════════════════════════════════════════════════════════
            //  TRANSPORT
            // ══════════════════════════════════════════════════════════════
            [
                'code' => 'TRN-ROU-001', 'name' => 'Réseau routier principal de l\'Afrique centrale',
                'name_en' => 'Central Africa Main Road Network',
                'abstract' => 'Réseau routier principal (routes nationales, régionales et corridors de transit) couvrant les 11 États membres de la CEEAC. Données issues d\'une compilation multi-sources (OpenStreetMap, UNEP, bases nationales) validées en 2023.',
                'cat' => 'TRN-ROU', 'geom' => 'LineString', 'source' => 'composite',
                'org' => 'CEEAC', 'status' => 'published', 'public' => true,
                'bbox' => [-18.0, -18.0, 33.0, 23.0], 'count' => 48320, 'size' => 145600000,
                'date' => '2023-06-01', 'ws' => 'ceeac', 'layer' => 'trn_road_network',
            ],
            [
                'code' => 'TRN-ROU-002', 'name' => 'Routes nationales du Cameroun',
                'name_en' => 'Cameroon National Roads',
                'abstract' => 'Réseau des routes nationales du Cameroun : RN1 (Yaoundé–Douala), RN3 (Yaoundé–Bafoussam), RN4 (Bafoussam–Bamenda) et ensemble du linéaire bitumé et en terre.',
                'cat' => 'TRN-ROU', 'geom' => 'LineString', 'source' => 'official',
                'org' => 'MINTP', 'status' => 'published', 'public' => true,
                'bbox' => [8.5, 1.7, 16.1, 12.4], 'count' => 8750, 'size' => 28400000,
                'date' => '2023-01-15', 'ws' => 'ceeac_national', 'layer' => 'cm_road_national',
            ],
            [
                'code' => 'TRN-ROU-003', 'name' => 'Réseau routier de la RDC',
                'name_en' => 'DRC Road Network',
                'abstract' => 'Réseau routier de la République Démocratique du Congo incluant routes nationales, provinciales et pistes rurales. Couverture nationale avec état de praticabilité estimé.',
                'cat' => 'TRN-ROU', 'geom' => 'LineString', 'source' => 'composite',
                'org' => 'IGC', 'status' => 'validated', 'public' => true,
                'bbox' => [12.2, -13.5, 31.3, 5.4], 'count' => 52100, 'size' => 198000000,
                'date' => '2022-11-01', 'ws' => 'ceeac_national', 'layer' => 'cd_road_network',
            ],
            [
                'code' => 'TRN-COR-001', 'name' => 'Corridors de transport CEMAC',
                'name_en' => 'CEMAC Transport Corridors',
                'abstract' => 'Les 8 corridors de transport prioritaires définis par le Plan Directeur Consensuel des Transports en Afrique Centrale (PDCT-AC). Corridors stratégiques pour l\'intégration régionale.',
                'cat' => 'TRN-COR', 'geom' => 'LineString', 'source' => 'official',
                'org' => 'CEMAC', 'status' => 'published', 'public' => true,
                'bbox' => [-5.0, -5.0, 30.0, 15.0], 'count' => 8, 'size' => 4500000,
                'date' => '2023-03-20', 'ws' => 'ceeac', 'layer' => 'trn_cemac_corridors',
            ],
            [
                'code' => 'TRN-AIR-001', 'name' => 'Aéroports internationaux CEEAC',
                'name_en' => 'ECCAS International Airports',
                'abstract' => 'Localisation des aéroports internationaux et régionaux des 11 États membres. Attributs : OACI, IATA, piste (m), fret (t/an), capacité passagers.',
                'cat' => 'TRN-AIR', 'geom' => 'Point', 'source' => 'official',
                'org' => 'CEEAC', 'status' => 'published', 'public' => true,
                'bbox' => [-12.0, -12.0, 32.0, 22.0], 'count' => 47, 'size' => 320000,
                'date' => '2023-07-01', 'ws' => 'ceeac', 'layer' => 'trn_airports',
            ],
            [
                'code' => 'TRN-MAR-001', 'name' => 'Ports maritimes et fluviaux',
                'name_en' => 'Maritime and River Ports',
                'abstract' => 'Ports stratégiques de l\'Afrique centrale : Douala, Libreville, Pointe-Noire, Matadi, Luanda, Malabo, Bangui (fluvial) et autres points d\'entrée portuaires.',
                'cat' => 'TRN-MAR', 'geom' => 'Point', 'source' => 'official',
                'org' => 'CEEAC', 'status' => 'published', 'public' => true,
                'bbox' => [8.0, -12.0, 25.0, 5.0], 'count' => 32, 'size' => 280000,
                'date' => '2023-05-15', 'ws' => 'ceeac', 'layer' => 'trn_ports',
            ],
            [
                'code' => 'TRN-FER-001', 'name' => 'Réseau ferroviaire de l\'Afrique centrale',
                'name_en' => 'Central Africa Railway Network',
                'abstract' => 'Réseau ferroviaire existant et projeté en Afrique centrale : Transcamerounais, CFCO (Congo), Matadi–Kinshasa, CFB Angola, CFLCO (Gabon).',
                'cat' => 'TRN-FER', 'geom' => 'LineString', 'source' => 'composite',
                'org' => 'CEEAC', 'status' => 'published', 'public' => true,
                'bbox' => [-14.0, -12.0, 27.0, 15.0], 'count' => 5820, 'size' => 18500000,
                'date' => '2022-09-01', 'ws' => 'ceeac', 'layer' => 'trn_railways',
            ],

            // ══════════════════════════════════════════════════════════════
            //  HYDROLOGIE
            // ══════════════════════════════════════════════════════════════
            [
                'code' => 'EAU-BAS-001', 'name' => 'Bassin hydrographique du fleuve Congo',
                'name_en' => 'Congo River Basin',
                'abstract' => 'Délimitation du bassin versant du fleuve Congo (3,7 millions km²), 2ème plus grand bassin tropical mondial. Données topographiques SRTM 30m. Sous-bassins inclus : Oubangui, Kasaï, Lomami, Lualaba.',
                'cat' => 'EAU-BAS', 'geom' => 'Polygon', 'source' => 'derived',
                'org' => 'COMIFAC', 'status' => 'published', 'public' => true,
                'bbox' => [11.0, -14.0, 31.0, 5.5], 'count' => 245, 'size' => 85000000,
                'date' => '2023-04-01', 'ws' => 'ceeac', 'layer' => 'eau_congo_basin',
            ],
            [
                'code' => 'EAU-FLV-001', 'name' => 'Réseau hydrographique de l\'Afrique centrale',
                'name_en' => 'Central Africa Hydrographic Network',
                'abstract' => 'Réseau hydrographique principal : fleuves Congo, Oubangui, Chari, Logone, Ogooué, Sanaga, Wouri, Likouala. Données HydroSHEDS 15 secondes d\'arc.',
                'cat' => 'EAU-FLV', 'geom' => 'LineString', 'source' => 'derived',
                'org' => 'CEEAC', 'status' => 'published', 'public' => true,
                'bbox' => [-18.0, -18.0, 36.0, 23.0], 'count' => 142800, 'size' => 520000000,
                'date' => '2023-01-01', 'ws' => 'ceeac', 'layer' => 'eau_hydro_network',
            ],
            [
                'code' => 'EAU-LAC-001', 'name' => 'Lac Tchad — évolution 1960–2023',
                'name_en' => 'Lake Chad Evolution 1960–2023',
                'abstract' => 'Séries temporelles de la superficie du Lac Tchad de 1960 à 2023 issues d\'imagerie satellite Landsat et Sentinel. Le lac a perdu 90% de sa superficie initiale (25 000 km² → 2 500 km²) — crise environnementale majeure.',
                'cat' => 'EAU-LAC', 'geom' => 'Polygon', 'source' => 'satellite',
                'org' => 'ME-TD', 'status' => 'published', 'public' => true,
                'bbox' => [13.0, 12.0, 15.5, 14.5], 'count' => 24, 'size' => 12000000,
                'date' => '2023-03-01', 'ws' => 'ceeac_enviro', 'layer' => 'eau_lac_tchad',
            ],
            [
                'code' => 'EAU-ZHU-001', 'name' => 'Zones humides d\'Afrique centrale',
                'name_en' => 'Central Africa Wetlands',
                'abstract' => 'Cartographie des zones humides (Ramsar et non Ramsar) : tourbières du bassin du Congo, zones d\'inondation périodique, mangroves côtières, plaines alluviales.',
                'cat' => 'EAU-ZHU', 'geom' => 'Polygon', 'source' => 'satellite',
                'org' => 'COMIFAC', 'status' => 'published', 'public' => true,
                'bbox' => [8.0, -14.0, 32.0, 6.0], 'count' => 3420, 'size' => 95000000,
                'date' => '2022-08-15', 'ws' => 'ceeac_enviro', 'layer' => 'eau_wetlands',
            ],

            // ══════════════════════════════════════════════════════════════
            //  FORÊTS
            // ══════════════════════════════════════════════════════════════
            [
                'code' => 'FOR-DEN-001', 'name' => 'Couverture forestière du bassin du Congo 2023',
                'name_en' => 'Congo Basin Forest Cover 2023',
                'abstract' => 'Carte de la couverture forestière du bassin du Congo au 1er janvier 2023. Résolution 30m (Landsat). Forêt dense humide, forêt sempervirente, forêt tropicale sèche. 2ème forêt tropicale mondiale après l\'Amazonie.',
                'cat' => 'FOR-DEN', 'geom' => 'Polygon', 'source' => 'satellite',
                'org' => 'COMIFAC', 'status' => 'published', 'public' => true,
                'bbox' => [8.0, -14.0, 31.0, 6.0], 'count' => 18420, 'size' => 890000000,
                'date' => '2023-03-15', 'ws' => 'ceeac_enviro', 'layer' => 'for_forest_cover_2023',
            ],
            [
                'code' => 'FOR-PRO-001', 'name' => 'Aires protégées de l\'Afrique centrale',
                'name_en' => 'Central Africa Protected Areas',
                'abstract' => 'Catalogue des aires protégées : parcs nationaux, réserves de biosphère, forêts classées, sanctuaires. Source : PAPACO/UICN. 280+ entités. Attributs : type UICN, superficie, statut légal, espèces phares.',
                'cat' => 'FOR-PRO', 'geom' => 'Polygon', 'source' => 'official',
                'org' => 'COMIFAC', 'status' => 'published', 'public' => true,
                'bbox' => [-5.0, -18.0, 32.0, 23.0], 'count' => 283, 'size' => 42000000,
                'date' => '2023-02-01', 'ws' => 'ceeac_enviro', 'layer' => 'for_protected_areas',
            ],
            [
                'code' => 'FOR-DEF-001', 'name' => 'Déforestation 2001–2023',
                'name_en' => 'Deforestation 2001–2023',
                'abstract' => 'Perte de couverture forestière entre 2001 et 2023 (Hansen Global Forest Change, Université du Maryland). Résolution 30m. Visualisation annuelle par année de perte.',
                'cat' => 'FOR-DEF', 'geom' => 'Polygon', 'source' => 'satellite',
                'org' => 'COMIFAC', 'status' => 'published', 'public' => true,
                'bbox' => [8.0, -13.0, 30.0, 6.0], 'count' => 215000, 'size' => 1200000000,
                'date' => '2023-06-15', 'ws' => 'ceeac_enviro', 'layer' => 'for_deforestation',
            ],
            [
                'code' => 'FOR-RED-001', 'name' => 'Zones REDD+ Cameroun',
                'name_en' => 'Cameroon REDD+ Zones',
                'abstract' => 'Zones d\'intervention REDD+ au Cameroun : concessions forestières sous aménagement durable, zones de conservation volontaire, zones agro-forestières. Crédits carbone certifiés VCS/CCB.',
                'cat' => 'FOR-RED', 'geom' => 'Polygon', 'source' => 'official',
                'org' => 'MINFOF', 'status' => 'validated', 'public' => true,
                'bbox' => [8.5, 1.5, 16.0, 7.0], 'count' => 42, 'size' => 38000000,
                'date' => '2022-12-01', 'ws' => 'ceeac_enviro', 'layer' => 'for_redd_cameroun',
            ],
            [
                'code' => 'FOR-DEN-002', 'name' => 'Forêts classées du Gabon',
                'name_en' => 'Gabon Forest Concessions',
                'abstract' => 'Délimitation des forêts de production classées au Gabon : concessions forestières actives, PFE (Permis Forestiers d\'Exploitation), inventaire des espèces commerciales.',
                'cat' => 'FOR-DEN', 'geom' => 'Polygon', 'source' => 'official',
                'org' => 'DGEF-GA', 'status' => 'published', 'public' => false,
                'bbox' => [8.7, -3.9, 14.5, 2.3], 'count' => 128, 'size' => 55000000,
                'date' => '2023-01-20', 'ws' => 'ceeac_national', 'layer' => 'ga_forest_concessions',
            ],

            // ══════════════════════════════════════════════════════════════
            //  ÉNERGIE
            // ══════════════════════════════════════════════════════════════
            [
                'code' => 'ENE-HYD-001', 'name' => 'Centrales hydroélectriques d\'Afrique centrale',
                'name_en' => 'Central Africa Hydropower Plants',
                'abstract' => 'Inventaire des centrales hydroélectriques en exploitation, construction et projet : Inga I&II (RDC), Grand Inga (projet), Lom Pangar (CM), Song Loulou (CM), Chollet (CM-CG), Deng Deng (CM), Sounda (CG).',
                'cat' => 'ENE-HYD', 'geom' => 'Point', 'source' => 'official',
                'org' => 'CEEAC', 'status' => 'published', 'public' => true,
                'bbox' => [-14.0, -15.0, 30.0, 15.0], 'count' => 67, 'size' => 850000,
                'date' => '2023-05-01', 'ws' => 'ceeac', 'layer' => 'ene_hydropower',
            ],
            [
                'code' => 'ENE-RES-001', 'name' => 'Réseau électrique haute tension CEEAC',
                'name_en' => 'ECCAS High Voltage Grid',
                'abstract' => 'Lignes de transport d\'énergie électrique haute tension (225kV et 400kV) existantes et projetées. Pool Energétique de l\'Afrique Centrale (PEAC). Interconnexions régionales.',
                'cat' => 'ENE-RES', 'geom' => 'LineString', 'source' => 'official',
                'org' => 'CEEAC', 'status' => 'validated', 'public' => false,
                'bbox' => [-14.0, -18.0, 31.0, 15.0], 'count' => 3240, 'size' => 9800000,
                'date' => '2023-02-15', 'ws' => 'ceeac', 'layer' => 'ene_hv_grid',
            ],
            [
                'code' => 'ENE-HYD-002', 'name' => 'Barrage de Lom Pangar — Zone d\'influence',
                'name_en' => 'Lom Pangar Dam — Influence Zone',
                'abstract' => 'Zone d\'influence du barrage hydroélectrique de Lom Pangar (Cameroun, 2017) : retenue de 6,2 milliards m³, capacité installée 30 MW, zone d\'inondation de 540 km². Impact sur le débit du Chari–Baguirmi.',
                'cat' => 'ENE-HYD', 'geom' => 'Polygon', 'source' => 'official',
                'org' => 'MINTP', 'status' => 'published', 'public' => true,
                'bbox' => [13.2, 5.0, 14.1, 6.2], 'count' => 1, 'size' => 4500000,
                'date' => '2022-06-01', 'ws' => 'ceeac_national', 'layer' => 'cm_lom_pangar',
            ],

            // ══════════════════════════════════════════════════════════════
            //  MINES & HYDROCARBURES
            // ══════════════════════════════════════════════════════════════
            [
                'code' => 'MIN-HYD-001', 'name' => 'Blocs pétroliers et gaziers — Golfe de Guinée',
                'name_en' => 'Oil & Gas Blocks — Gulf of Guinea',
                'abstract' => 'Délimitation des blocs d\'exploration et d\'exploitation pétrolière et gazière dans le Golfe de Guinée et l\'arrière-pays (Cameroun, Gabon, Congo, Angola, Guinée Équatoriale, Sao Tomé). Données SNPC, SNH, Sonangol.',
                'cat' => 'MIN-HYD', 'geom' => 'Polygon', 'source' => 'official',
                'org' => 'CEEAC', 'status' => 'published', 'public' => false,
                'bbox' => [-14.0, -7.0, 18.0, 5.0], 'count' => 142, 'size' => 68000000,
                'date' => '2023-01-10', 'ws' => 'ceeac', 'layer' => 'min_oil_gas_blocks',
            ],
            [
                'code' => 'MIN-GIS-001', 'name' => 'Gisements miniers connus',
                'name_en' => 'Known Mineral Deposits',
                'abstract' => 'Inventaire des gisements miniers connus : coltan (RDC), diamant (RCA, Angola), manganèse (Gabon), fer (Cameroun, Gabon), uranium (RCA), bauxite (Cameroun), cuivre (RDC, Angola).',
                'cat' => 'MIN-GIS', 'geom' => 'Point', 'source' => 'composite',
                'org' => 'CEEAC', 'status' => 'validated', 'public' => false,
                'bbox' => [-18.0, -18.0, 33.0, 23.0], 'count' => 834, 'size' => 12400000,
                'date' => '2022-11-15', 'ws' => 'ceeac', 'layer' => 'min_deposits',
            ],
            [
                'code' => 'MIN-PER-001', 'name' => 'Permis miniers en cours — RDC',
                'name_en' => 'Active Mining Permits — DRC',
                'abstract' => 'Périmètres miniers actifs en RDC : permis d\'exploration (PE) et permis d\'exploitation (PEEX). Source : Cadastre Minier (CAMI) — données 2023.',
                'cat' => 'MIN-PER', 'geom' => 'Polygon', 'source' => 'official',
                'org' => 'MEDD-RDC', 'status' => 'published', 'public' => false,
                'bbox' => [12.0, -13.5, 31.5, 5.5], 'count' => 2840, 'size' => 95000000,
                'date' => '2023-06-30', 'ws' => 'ceeac_national', 'layer' => 'cd_mining_permits',
            ],
            [
                'code' => 'MIN-HYD-002', 'name' => 'Pipeline Trans-Cameroun-Tchad',
                'name_en' => 'Chad–Cameroon Pipeline',
                'abstract' => 'Tracé du pipeline d\'exportation de brut Tchad–Cameroun (1 070 km) de Doba (TD) à Kribi (CM). Opérationnel depuis 2003. Zone tampon environnementale de 50m de part et d\'autre.',
                'cat' => 'MIN-HYD', 'geom' => 'LineString', 'source' => 'official',
                'org' => 'MINTP', 'status' => 'published', 'public' => true,
                'bbox' => [14.5, 2.5, 16.2, 9.0], 'count' => 1, 'size' => 3200000,
                'date' => '2022-03-15', 'ws' => 'ceeac_national', 'layer' => 'min_chad_cam_pipeline',
            ],

            // ══════════════════════════════════════════════════════════════
            //  DÉMOGRAPHIE
            // ══════════════════════════════════════════════════════════════
            [
                'code' => 'DEM-POP-001', 'name' => 'Densité de population CEEAC 2022',
                'name_en' => 'ECCAS Population Density 2022',
                'abstract' => 'Densité de population par km² pour les 11 États membres. Maillage de 1 km × 1 km (WorldPop 2022). Représentation par quintiles. Population totale estimée : 250 millions d\'habitants.',
                'cat' => 'DEM-POP', 'geom' => 'Polygon', 'source' => 'derived',
                'org' => 'PNUD/UNDP', 'status' => 'published', 'public' => true,
                'bbox' => [-18.0, -18.0, 33.0, 23.0], 'count' => 6842100, 'size' => 2450000000,
                'date' => '2023-01-01', 'ws' => 'ceeac', 'layer' => 'dem_population_density',
            ],
            [
                'code' => 'DEM-URB-001', 'name' => 'Agglomérations urbaines CEEAC',
                'name_en' => 'ECCAS Urban Agglomerations',
                'abstract' => 'Périmètres urbains et données socio-économiques des grandes villes : Kinshasa (15M), Luanda (8M), Douala (4M), Yaoundé (4M), Brazzaville (2M), Libreville (1M) et 250+ villes secondaires.',
                'cat' => 'DEM-URB', 'geom' => 'Point', 'source' => 'composite',
                'org' => 'CEEAC', 'status' => 'published', 'public' => true,
                'bbox' => [-18.0, -18.0, 33.0, 23.0], 'count' => 284, 'size' => 8500000,
                'date' => '2023-04-01', 'ws' => 'ceeac', 'layer' => 'dem_urban_areas',
            ],
            [
                'code' => 'DEM-DEP-001', 'name' => 'Déplacements forcés — Afrique centrale 2023',
                'name_en' => 'Forced Displacement — Central Africa 2023',
                'abstract' => 'Zones d\'origine et d\'accueil des personnes déplacées (PDI) et réfugiés. Sources HCR/UNHCR 2023. Contextes : Est DRC, RCA, Tchad. Estimation : 7,5 millions de déplacés dans la région.',
                'cat' => 'DEM-DEP', 'geom' => 'Polygon', 'source' => 'official',
                'org' => 'PNUD/UNDP', 'status' => 'validated', 'public' => true,
                'bbox' => [12.0, -6.0, 33.0, 15.0], 'count' => 428, 'size' => 18000000,
                'date' => '2023-06-20', 'ws' => 'ceeac', 'layer' => 'dem_displacement',
            ],

            // ══════════════════════════════════════════════════════════════
            //  ADMINISTRATION
            // ══════════════════════════════════════════════════════════════
            [
                'code' => 'ADM-LIM-001', 'name' => 'Limites nationales CEEAC',
                'name_en' => 'ECCAS National Boundaries',
                'abstract' => 'Frontières terrestres et maritimes officielles des 11 États membres de la CEEAC. Source OCHA COD — SALB (Second Administrative Level Boundaries). Précision 1:250 000.',
                'cat' => 'ADM-LIM', 'geom' => 'Polygon', 'source' => 'official',
                'org' => 'CEEAC', 'status' => 'published', 'public' => true,
                'bbox' => [-18.0, -18.0, 33.0, 23.0], 'count' => 11, 'size' => 45000000,
                'date' => '2023-01-01', 'ws' => 'ceeac', 'layer' => 'adm_national_boundaries',
            ],
            [
                'code' => 'ADM-LIM-002', 'name' => 'Découpages administratifs — Niveau 1',
                'name_en' => 'Administrative Boundaries Level 1',
                'abstract' => 'Régions, provinces et états des 11 membres CEEAC au niveau 1 (ADM1). Géométries simplifiées à 1:500 000 pour visualisation régionale. Attributs : population, superficie, chef-lieu.',
                'cat' => 'ADM-LIM', 'geom' => 'Polygon', 'source' => 'official',
                'org' => 'CEEAC', 'status' => 'published', 'public' => true,
                'bbox' => [-18.0, -18.0, 33.0, 23.0], 'count' => 134, 'size' => 120000000,
                'date' => '2023-01-01', 'ws' => 'ceeac', 'layer' => 'adm_level1',
            ],
            [
                'code' => 'ADM-CAP-001', 'name' => 'Capitales et villes principales CEEAC',
                'name_en' => 'Capitals and Main Cities',
                'abstract' => 'Localisation des capitales nationales, capitales provinciales et villes de plus de 50 000 habitants. Attributs : population, altitude, coordonnées IGN/GPS.',
                'cat' => 'ADM-CAP', 'geom' => 'Point', 'source' => 'official',
                'org' => 'CEEAC', 'status' => 'published', 'public' => true,
                'bbox' => [-18.0, -18.0, 33.0, 23.0], 'count' => 512, 'size' => 4500000,
                'date' => '2023-01-01', 'ws' => 'ceeac', 'layer' => 'adm_cities',
            ],

            // ══════════════════════════════════════════════════════════════
            //  ENVIRONNEMENT / RISQUES
            // ══════════════════════════════════════════════════════════════
            [
                'code' => 'ENV-INO-001', 'name' => 'Zones inondables — Bassins fluviaux',
                'name_en' => 'Flood Prone Areas — River Basins',
                'abstract' => 'Cartographie des zones à risque d\'inondation fluviale pour les principaux bassins hydrographiques. Périodes de retour 2, 10, 100 ans. Modélisation hydraulique MIKE FLOOD. Zones de crue fréquente du bassin du Congo, Chari-Logone.',
                'cat' => 'ENV-INO', 'geom' => 'Polygon', 'source' => 'derived',
                'org' => 'CEEAC', 'status' => 'published', 'public' => true,
                'bbox' => [8.0, -12.0, 32.0, 15.0], 'count' => 8420, 'size' => 210000000,
                'date' => '2022-10-01', 'ws' => 'ceeac_enviro', 'layer' => 'env_flood_zones',
            ],
            [
                'code' => 'ENV-RIS-001', 'name' => 'Zones à risque de sécheresse',
                'name_en' => 'Drought Risk Zones',
                'abstract' => 'Classification des zones à risque de sécheresse par niveau de vulnérabilité : extrême (Sahel tchadien), élevé, modéré, faible. Indice SPI (Standard Precipitation Index) 1980–2022.',
                'cat' => 'ENV-RIS', 'geom' => 'Polygon', 'source' => 'derived',
                'org' => 'FAO', 'status' => 'published', 'public' => true,
                'bbox' => [-5.0, -5.0, 33.0, 23.0], 'count' => 2840, 'size' => 95000000,
                'date' => '2023-03-01', 'ws' => 'ceeac_enviro', 'layer' => 'env_drought_risk',
            ],

            // ══════════════════════════════════════════════════════════════
            //  TOPOGRAPHIE
            // ══════════════════════════════════════════════════════════════
            [
                'code' => 'TOPO-MNT-001', 'name' => 'Modèle Numérique de Terrain SRTM 90m',
                'name_en' => 'SRTM 90m Digital Elevation Model',
                'abstract' => 'Modèle numérique de terrain SRTM v4.1 (NASA/CGIAR) à résolution 90m couvrant l\'Afrique centrale. Altitudes de -10m à 4 507m (Mont Cameroun). Dérivés : pentes, orientations, ombrage topographique.',
                'cat' => 'TOPO-MNT', 'geom' => 'Polygon', 'source' => 'satellite',
                'org' => 'INC', 'status' => 'published', 'public' => true,
                'bbox' => [-18.0, -18.0, 33.0, 23.0], 'count' => 1, 'size' => 4800000000,
                'date' => '2014-01-01', 'ws' => 'ceeac', 'layer' => 'topo_srtm_90m',
            ],

            // ══════════════════════════════════════════════════════════════
            //  SANTÉ
            // ══════════════════════════════════════════════════════════════
            [
                'code' => 'SAN-INF-001', 'name' => 'Infrastructures sanitaires — Afrique centrale',
                'name_en' => 'Health Infrastructure — Central Africa',
                'abstract' => 'Localisation des structures de santé : hôpitaux de référence, hôpitaux de district, centres de santé, postes de santé. Source : DHIS2 (WHO), données 2022. 18 500+ établissements géoréférencés.',
                'cat' => 'SAN-INF', 'geom' => 'Point', 'source' => 'official',
                'org' => 'PNUD/UNDP', 'status' => 'published', 'public' => true,
                'bbox' => [-18.0, -18.0, 33.0, 23.0], 'count' => 18540, 'size' => 42000000,
                'date' => '2022-12-31', 'ws' => 'ceeac', 'layer' => 'san_health_facilities',
            ],

            // ══════════════════════════════════════════════════════════════
            //  AGRICULTURE
            // ══════════════════════════════════════════════════════════════
            [
                'code' => 'AGR-CUL-001', 'name' => 'Zones agricoles de l\'Afrique centrale',
                'name_en' => 'Agricultural Zones — Central Africa',
                'abstract' => 'Occupation du sol agricole : cultures vivrières (manioc, maïs, sorgho), cultures de rente (cacao, café, palmier), pâturages. Modélisation MODIS/Landsat — mise à jour annuelle. Résolution 500m.',
                'cat' => 'AGR-CUL', 'geom' => 'Polygon', 'source' => 'satellite',
                'org' => 'FAO', 'status' => 'validated', 'public' => true,
                'bbox' => [-18.0, -18.0, 33.0, 23.0], 'count' => 125000, 'size' => 640000000,
                'date' => '2023-02-01', 'ws' => 'ceeac_enviro', 'layer' => 'agr_land_use',
            ],

            // ══════════════════════════════════════════════════════════════
            //  OCÉANS & CÔTES
            // ══════════════════════════════════════════════════════════════
            [
                'code' => 'OCD-ZEE-001', 'name' => 'Zones Économiques Exclusives — Golfe de Guinée',
                'name_en' => 'EEZ — Gulf of Guinea',
                'abstract' => 'Délimitation des ZEE (200 miles nautiques) des États côtiers de la CEEAC dans le Golfe de Guinée : Cameroun, Congo, Gabon, Guinée Équatoriale, Angola, Sao Tomé. Source VLIZ — Marine Regions.',
                'cat' => 'OCD-ZEE', 'geom' => 'Polygon', 'source' => 'official',
                'org' => 'CEEAC', 'status' => 'published', 'public' => true,
                'bbox' => [-14.0, -18.0, 15.0, 4.0], 'count' => 6, 'size' => 15000000,
                'date' => '2022-01-01', 'ws' => 'ceeac', 'layer' => 'ocd_eez',
            ],
            [
                'code' => 'INF-EAU-001', 'name' => 'Points d\'eau potable — Zones rurales',
                'name_en' => 'Rural Drinking Water Points',
                'abstract' => 'Localisation des points d\'eau potable en zones rurales : forages, puits, sources aménagées, bornes fontaines. Données collectées par enquêtes terrain 2021–2023 dans 8 pays.',
                'cat' => 'INF-EAU', 'geom' => 'Point', 'source' => 'field',
                'org' => 'FAO', 'status' => 'published', 'public' => true,
                'bbox' => [-18.0, -18.0, 33.0, 23.0], 'count' => 24800, 'size' => 58000000,
                'date' => '2023-04-15', 'ws' => 'ceeac', 'layer' => 'inf_water_points',
            ],
        ];

        foreach ($layers as $l) {
            $catId  = $cats[$l['cat']] ?? null;
            $orgId  = $orgs[$l['org']] ?? null;
            $sensId = $l['public'] ? $sensPublic : $sensRestricted;

            DB::table('sig_layers')->updateOrInsert(
                ['code' => $l['code']],
                [
                    'category_id'        => $catId,
                    'owner_id'           => $ownerId,
                    'organisation_id'    => $orgId,
                    'crs_id'             => $crs4326,
                    'sensitivity_level_id' => $sensId,
                    'code'               => $l['code'],
                    'name'               => $l['name'],
                    'name_en'            => $l['name_en'],
                    'abstract'           => $l['abstract'],
                    'geometry_type'      => $l['geom'],
                    'source_type'        => $l['source'],
                    'status'             => $l['status'],
                    'geoserver_workspace'=> $l['ws'],
                    'geoserver_store'    => $l['ws'] . '_postgis',
                    'geoserver_layer'    => $l['layer'],
                    'is_public'          => $l['public'],
                    'is_queryable'       => true,
                    'is_downloadable'    => $l['public'],
                    'bbox_min_x'         => $l['bbox'][0],
                    'bbox_min_y'         => $l['bbox'][1],
                    'bbox_max_x'         => $l['bbox'][2],
                    'bbox_max_y'         => $l['bbox'][3],
                    'feature_count'      => $l['count'],
                    'file_size_bytes'    => $l['size'],
                    'data_date'          => $l['date'],
                    'last_update_date'   => $l['date'],
                    'created_at'         => $now,
                    'updated_at'         => $now,
                ]
            );
        }

        $this->command->info(count($layers) . ' couches SIG créées.');
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class CeeacMassiveDemoSeeder extends Seeder
{
    private array $regionalImages = [
        'https://images.unsplash.com/photo-1465379944081-7f47de8d74ac?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1472396961693-142e6e269027?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=1200&q=80',
        'https://images.unsplash.com/photo-1521295121783-8a321d551ad2?auto=format&fit=crop&w=1200&q=80',
    ];

    private array $countries = [
        ['iso2' => 'AO', 'iso3' => 'AGO', 'name' => 'Angola', 'name_en' => 'Angola', 'name_pt' => 'Angola', 'capital' => 'Luanda', 'phone_code' => '+244', 'currency_code' => 'AOA', 'currency_name' => 'Kwanza', 'official_language' => 'pt', 'area_km2' => 1246700, 'population' => 36750000, 'center' => [-11.2027, 17.8739], 'bbox' => [11.4, -18.1, 24.1, -4.3], 'regions' => ['Luanda', 'Benguela', 'Huambo', 'Huila', 'Moxico', 'Lunda Norte', 'Cabinda', 'Cuanza Sul'], 'cities' => ['Luanda', 'Benguela', 'Huambo', 'Lubango', 'Saurimo', 'Cabinda', 'Sumbe', 'Malanje'], 'admin_labels' => ['Provincia', 'Municipio', 'Comuna']],
        ['iso2' => 'CM', 'iso3' => 'CMR', 'name' => 'Cameroun', 'name_en' => 'Cameroon', 'name_pt' => 'Camaroes', 'capital' => 'Yaounde', 'phone_code' => '+237', 'currency_code' => 'XAF', 'currency_name' => 'Franc CFA', 'official_language' => 'fr', 'area_km2' => 475442, 'population' => 28700000, 'center' => [5.6911, 12.7396], 'bbox' => [8.3, 1.6, 16.3, 13.1], 'regions' => ['Centre', 'Littoral', 'Ouest', 'Nord', 'Extreme-Nord', 'Adamaoua', 'Sud', 'Est', 'Nord-Ouest', 'Sud-Ouest'], 'cities' => ['Yaounde', 'Douala', 'Bafoussam', 'Maroua', 'Garoua', 'Bertoua', 'Ebolowa', 'Ngaoundere'], 'admin_labels' => ['Region', 'Departement', 'Commune']],
        ['iso2' => 'CF', 'iso3' => 'CAF', 'name' => 'Republique centrafricaine', 'name_en' => 'Central African Republic', 'name_pt' => 'Republica Centro-Africana', 'capital' => 'Bangui', 'phone_code' => '+236', 'currency_code' => 'XAF', 'currency_name' => 'Franc CFA', 'official_language' => 'fr', 'area_km2' => 622984, 'population' => 5750000, 'center' => [6.6111, 20.9394], 'bbox' => [14.4, 2.2, 27.5, 11.1], 'regions' => ['Bangui', 'Ombella-Mpoko', 'Lobaye', 'Nana-Mambere', 'Ouaka', 'Haute-Kotto'], 'cities' => ['Bangui', 'Bimbo', 'Mbaiki', 'Bouar', 'Bambari', 'Bria', 'Berberati'], 'admin_labels' => ['Prefecture', 'Sous-prefecture', 'Commune']],
        ['iso2' => 'CG', 'iso3' => 'COG', 'name' => 'Congo', 'name_en' => 'Republic of the Congo', 'name_pt' => 'Republica do Congo', 'capital' => 'Brazzaville', 'phone_code' => '+242', 'currency_code' => 'XAF', 'currency_name' => 'Franc CFA', 'official_language' => 'fr', 'area_km2' => 342000, 'population' => 6100000, 'center' => [-0.2280, 15.8277], 'bbox' => [11.0, -5.2, 18.7, 3.8], 'regions' => ['Brazzaville', 'Pointe-Noire', 'Pool', 'Plateaux', 'Cuvette', 'Cuvette-Ouest', 'Likouala', 'Sangha', 'Lekoumou', 'Niari', 'Bouenza', 'Kouilou'], 'cities' => ['Brazzaville', 'Pointe-Noire', 'Dolisie', 'Owando', 'Impfondo', 'Ouesso', 'Gamboma', 'Madingou'], 'admin_labels' => ['Departement', 'District', 'Commune']],
        ['iso2' => 'CD', 'iso3' => 'COD', 'name' => 'Republique democratique du Congo', 'name_en' => 'Democratic Republic of the Congo', 'name_pt' => 'Republica Democratica do Congo', 'capital' => 'Kinshasa', 'phone_code' => '+243', 'currency_code' => 'CDF', 'currency_name' => 'Franc congolais', 'official_language' => 'fr', 'area_km2' => 2344858, 'population' => 111000000, 'center' => [-2.8797, 23.6560], 'bbox' => [12.2, -13.5, 31.4, 5.4], 'regions' => ['Kinshasa', 'Kongo Central', 'Kwilu', 'Mai-Ndombe', 'Equateur', 'Tshopo', 'Nord-Kivu', 'Sud-Kivu', 'Tanganyika', 'Haut-Katanga', 'Kasai', 'Kasai-Central', 'Kasai-Oriental', 'Lualaba', 'Ituri'], 'cities' => ['Kinshasa', 'Matadi', 'Mbandaka', 'Kisangani', 'Goma', 'Bukavu', 'Lubumbashi', 'Kananga'], 'admin_labels' => ['Province', 'Territoire', 'Ville']],
        ['iso2' => 'GA', 'iso3' => 'GAB', 'name' => 'Gabon', 'name_en' => 'Gabon', 'name_pt' => 'Gabao', 'capital' => 'Libreville', 'phone_code' => '+241', 'currency_code' => 'XAF', 'currency_name' => 'Franc CFA', 'official_language' => 'fr', 'area_km2' => 267668, 'population' => 2450000, 'center' => [-0.8037, 11.6094], 'bbox' => [8.5, -4.1, 14.5, 2.4], 'regions' => ['Estuaire', 'Haut-Ogooue', 'Moyen-Ogooue', 'Ngounie', 'Nyanga', 'Ogooue-Ivindo', 'Ogooue-Lolo', 'Ogooue-Maritime', 'Woleu-Ntem'], 'cities' => ['Libreville', 'Port-Gentil', 'Franceville', 'Oyem', 'Lambarene', 'Mouila', 'Makokou', 'Tchibanga'], 'admin_labels' => ['Province', 'Departement', 'Commune']],
        ['iso2' => 'GQ', 'iso3' => 'GNQ', 'name' => 'Guinee equatoriale', 'name_en' => 'Equatorial Guinea', 'name_pt' => 'Guine Equatorial', 'capital' => 'Malabo', 'phone_code' => '+240', 'currency_code' => 'XAF', 'currency_name' => 'Franc CFA', 'official_language' => 'es', 'area_km2' => 28051, 'population' => 1780000, 'center' => [1.6508, 10.2679], 'bbox' => [8.4, 0.8, 11.4, 3.9], 'regions' => ['Bioko Norte', 'Litoral', 'Centro Sur'], 'cities' => ['Malabo', 'Bata', 'Evinayong', 'Ebebiyin', 'Mongomo', 'Luba'], 'admin_labels' => ['Provincia', 'Distrito', 'Municipio']],
        ['iso2' => 'ST', 'iso3' => 'STP', 'name' => 'Sao Tome-et-Principe', 'name_en' => 'Sao Tome and Principe', 'name_pt' => 'Sao Tome e Principe', 'capital' => 'Sao Tome', 'phone_code' => '+239', 'currency_code' => 'STN', 'currency_name' => 'Dobra', 'official_language' => 'pt', 'area_km2' => 964, 'population' => 240000, 'center' => [0.2554, 6.6131], 'bbox' => [6.3, -0.1, 7.5, 1.8], 'regions' => ['Agua Grande', 'Me-Zochi', 'Principe'], 'cities' => ['Sao Tome', 'Trindade', 'Santo Amaro', 'Neves', 'Santana', 'Santo Antonio'], 'admin_labels' => ['Distrito', 'Localidade', 'Comuna']],
        ['iso2' => 'TD', 'iso3' => 'TCD', 'name' => 'Tchad', 'name_en' => 'Chad', 'name_pt' => 'Chade', 'capital' => "N'Djamena", 'phone_code' => '+235', 'currency_code' => 'XAF', 'currency_name' => 'Franc CFA', 'official_language' => 'fr', 'area_km2' => 1284000, 'population' => 19000000, 'center' => [15.4542, 18.7322], 'bbox' => [13.4, 7.4, 24.1, 23.4], 'regions' => ["N'Djamena", 'Lac', 'Kanem', 'Chari-Baguirmi', 'Logone Occidental', 'Logone Oriental', 'Mayo-Kebbi Est', 'Wadi Fira'], 'cities' => ["N'Djamena", 'Moundou', 'Sarh', 'Abeche', 'Bol', 'Mongo', 'Bongor', 'Pala'], 'admin_labels' => ['Province', 'Departement', 'Commune']],
    ];

    public function run(): void
    {
        $this->resetTables();
        $this->seedCountries();
        $this->call([
            CoordinateReferenceSystemsSeeder::class,
            ThematicDomainsSeeder::class,
            SensitivityLevelsSeeder::class,
            LayerCategoriesSeeder::class,
        ]);

        $organisationIds = $this->seedOrganisations();
        $this->seedDepartments($organisationIds);
        $territory = $this->seedAdministrativeData();
        $userRecords = $this->seedUsers($organisationIds);
        $layerRecords = $this->seedLayers($userRecords, $organisationIds);
        $datasetRecords = $this->seedDatasets($userRecords, $organisationIds, $layerRecords);
        $projectRecords = $this->seedProjects($userRecords, $organisationIds, $territory['regions'], $layerRecords);
        $documentRecords = $this->seedDocuments($userRecords, $organisationIds, $projectRecords, $territory['regions']);
        $this->seedGeoServer($layerRecords);
        $this->seedMapViews($userRecords, $layerRecords);
        $this->seedUserLayerPermissions($userRecords, $layerRecords);
        $this->seedWorkflowHistories($userRecords, $layerRecords, $datasetRecords, $documentRecords, $projectRecords);
        $this->seedLogs($userRecords, $datasetRecords, $documentRecords);
        $this->seedAudits($userRecords, $layerRecords, $datasetRecords, $documentRecords, $projectRecords);

        $this->command->info('Dataset de demonstration SIG-CEEAC genere avec succes.');
    }

    private function resetTables(): void
    {
        $tables = [
            'map_views', 'ogc_services', 'geoserver_stores', 'geoserver_workspaces',
            'user_layer_permissions', 'api_access_logs', 'download_logs', 'workflow_histories', 'audits',
            'project_layer', 'project_country', 'project_members',
            'documents', 'document_country', 'datasets', 'dataset_country', 'dataset_layer',
            'layer_country', 'sig_layers', 'departments', 'administrative_units', 'administrative_levels',
            'projects', 'organisations', 'layer_categories', 'thematic_domains',
            'coordinate_reference_systems', 'sensitivity_levels', 'countries',
            'personal_access_tokens', 'model_has_roles', 'model_has_permissions',
            'users', 'sessions', 'password_reset_tokens',
        ];

        foreach ($tables as $table) {
            DB::statement("TRUNCATE TABLE {$table} RESTART IDENTITY CASCADE");
        }
    }

    private function seedCountries(): void
    {
        foreach ($this->countries as $country) {
            [$lat, $lng] = $country['center'];

            $countryId = DB::table('countries')->insertGetId([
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
                'flag_path' => sprintf('https://flagcdn.com/w320/%s.png', strtolower($country['iso2'])),
                'centroid_lat' => $lat,
                'centroid_lng' => $lng,
                'metadata' => json_encode([
                    'bbox' => $country['bbox'],
                    'hero_image_url' => $this->pickImage($country['iso2']),
                    'official_languages' => [$country['official_language']],
                ], JSON_UNESCAPED_SLASHES),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            [$minLng, $minLat, $maxLng, $maxLat] = $country['bbox'];
            DB::statement(
                "UPDATE countries SET boundary = ST_GeomFromText(?, 4326) WHERE id = ?",
                [$this->bboxPolygonWkt($minLng, $minLat, $maxLng, $maxLat), $countryId]
            );
        }
    }

    private function seedOrganisations(): array
    {
        $countryIds = DB::table('countries')->pluck('id', 'iso2');
        $rows = [
            ['iso' => 'GA', 'name' => 'Commission de la CEEAC', 'acronym' => 'CEEAC', 'type' => 'commission', 'city' => 'Libreville'],
            ['iso' => 'CM', 'name' => 'Commission des Forets d Afrique Centrale', 'acronym' => 'COMIFAC', 'type' => 'commission', 'city' => 'Yaounde'],
            ['iso' => null, 'name' => 'Banque africaine de developpement', 'acronym' => 'BAD', 'type' => 'international', 'city' => 'Abidjan'],
            ['iso' => null, 'name' => 'Banque mondiale Programme Afrique centrale', 'acronym' => 'BM', 'type' => 'international', 'city' => 'Washington'],
            ['iso' => 'CM', 'name' => 'Programme des Nations Unies pour le developpement Afrique centrale', 'acronym' => 'PNUD', 'type' => 'international', 'city' => 'Yaounde'],
            ['iso' => null, 'name' => 'Union europeenne Partenariat Afrique centrale', 'acronym' => 'UE', 'type' => 'international', 'city' => 'Bruxelles'],
            ['iso' => null, 'name' => 'Agence francaise de developpement Afrique centrale', 'acronym' => 'AFD', 'type' => 'international', 'city' => 'Paris'],
            ['iso' => null, 'name' => 'Organisation des Nations Unies pour l alimentation et l agriculture', 'acronym' => 'FAO', 'type' => 'international', 'city' => 'Rome'],
        ];

        $nationalOrgs = [
            'AO' => [['Ministerio do Ambiente de Angola', 'MINAMB', 'ministry', 'Luanda'], ['Instituto Geografico e Cadastral de Angola', 'IGCA', 'agency', 'Luanda'], ['Ministerio das Obras Publicas Transportes e Comunicacoes', 'MOPTC-AO', 'ministry', 'Luanda'], ['Empresa Nacional de Aguas de Angola', 'ENA-AO', 'agency', 'Benguela']],
            'CM' => [['Institut national de cartographie du Cameroun', 'INC-CM', 'agency', 'Yaounde'], ['Ministere des Travaux publics du Cameroun', 'MINTP', 'ministry', 'Yaounde'], ['Ministere des Forets et de la Faune', 'MINFOF', 'ministry', 'Yaounde'], ['Ministere de l Eau et de l Energie', 'MINEE-CM', 'ministry', 'Yaounde']],
            'CF' => [['Ministere de l Amenagement du territoire de la RCA', 'MAT-RCA', 'ministry', 'Bangui'], ['Institut centrafricain de cartographie', 'ICC-RCA', 'agency', 'Bangui'], ['Ministere des Eaux Forets Chasse et Peche', 'MEFCP', 'ministry', 'Bangui'], ['Agence centrafricaine de developpement rural', 'ACDR', 'agency', 'Bambari']],
            'CG' => [['Institut geographique national du Congo', 'IGN-CG', 'agency', 'Brazzaville'], ['Ministere de l Amenagement du territoire du Congo', 'MAT-CG', 'ministry', 'Brazzaville'], ['Ministere de l Energie et de l Hydraulique', 'MEH-CG', 'ministry', 'Brazzaville'], ['Port autonome de Pointe-Noire', 'PAPN', 'agency', 'Pointe-Noire']],
            'CD' => [['Institut geographique du Congo', 'IGC', 'agency', 'Kinshasa'], ['Ministere de l Environnement et developpement durable', 'MEDD-RDC', 'ministry', 'Kinshasa'], ['Agence congolaise de l environnement', 'ACE-RDC', 'agency', 'Kinshasa'], ['Cellule infrastructures et corridors RDC', 'CIC-RDC', 'agency', 'Lubumbashi']],
            'GA' => [['Centre national de cartographie et teledetection', 'CNTG', 'agency', 'Libreville'], ['Agence nationale des parcs nationaux', 'ANPN', 'agency', 'Libreville'], ['Direction generale des eaux et forets', 'DGEF-GA', 'ministry', 'Libreville'], ['Societe d energie et d eau du Gabon', 'SEEG', 'agency', 'Libreville']],
            'GQ' => [['Ministerio de Obras Publicas y Urbanismo', 'MOPU-GQ', 'ministry', 'Malabo'], ['Ministerio de Pesca y Medio Ambiente', 'MPMA-GQ', 'ministry', 'Malabo'], ['Instituto geografico de Guinea Ecuatorial', 'IGE-GQ', 'agency', 'Bata'], ['Agencia de desarrollo de infraestructura insular', 'ADII-GQ', 'agency', 'Malabo']],
            'ST' => [['Direccao do Ordenamento do Territorio', 'DOT-ST', 'ministry', 'Sao Tome'], ['Agencia nacional de agua e saneamento', 'ANAS-ST', 'agency', 'Sao Tome'], ['Instituto nacional de estatistica e cartografia', 'INEC-ST', 'agency', 'Sao Tome'], ['Direccao regional do Principe', 'DRP-ST', 'agency', 'Santo Antonio']],
            'TD' => [['Institut national de cartographie du Tchad', 'INC-TD', 'agency', "N'Djamena"], ['Ministere de l Environnement du Tchad', 'ME-TD', 'ministry', "N'Djamena"], ['Ministere des Infrastructures du Tchad', 'MI-TD', 'ministry', "N'Djamena"], ['Agence du bassin du Lac Tchad Tchad', 'ABLT-TD', 'agency', 'Bol']],
        ];

        foreach ($rows as $row) {
            DB::table('organisations')->insert([
                'parent_id' => null,
                'country_id' => $row['iso'] ? ($countryIds[$row['iso']] ?? null) : null,
                'name' => $row['name'],
                'acronym' => $row['acronym'],
                'type' => $row['type'],
                'description' => 'Organisation strategique alimentee dans le jeu de demonstration CEEAC.',
                'website' => 'https://sig-ceeac.test/demo/' . Str::slug($row['acronym']),
                'email' => strtolower($row['acronym']) . '@sig-ceeac.org',
                'phone' => '+241 01 00 00 00',
                'address' => 'Siege institutionnel de demonstration',
                'city' => $row['city'],
                'is_active' => true,
                'metadata' => json_encode(['image_url' => $this->pickImage($row['acronym'])], JSON_UNESCAPED_SLASHES),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($nationalOrgs as $iso => $orgs) {
            foreach ($orgs as [$name, $acronym, $type, $city]) {
                DB::table('organisations')->insert([
                    'parent_id' => null,
                    'country_id' => $countryIds[$iso],
                    'name' => $name,
                    'acronym' => $acronym,
                    'type' => $type,
                    'description' => 'Organisation nationale cle pour la gouvernance geospatiale, les infrastructures ou les ressources naturelles.',
                    'website' => 'https://sig-ceeac.test/demo/' . Str::slug($acronym),
                    'email' => strtolower($acronym) . '@sig-ceeac.org',
                    'phone' => '+237 6 70 00 00 00',
                    'address' => 'Boulevard de la cooperation regionale',
                    'city' => $city,
                    'is_active' => true,
                    'metadata' => json_encode(['image_url' => $this->pickImage($iso . $acronym)], JSON_UNESCAPED_SLASHES),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return DB::table('organisations')->pluck('id', 'acronym')->all();
    }

    private function seedDepartments(array $organisationIds): void
    {
        $departmentTemplates = [
            ['Direction SIG et innovation', 'SIG'],
            ['Planification et suivi des projets', 'PSP'],
            ['Infrastructure et mobilite', 'INF'],
            ['Environnement et resilience', 'ENV'],
        ];

        foreach ($organisationIds as $acronym => $organisationId) {
            foreach ($departmentTemplates as $index => [$name, $code]) {
                DB::table('departments')->insert([
                    'organisation_id' => $organisationId,
                    'parent_id' => null,
                    'name' => $name,
                    'code' => $acronym . '-' . $code,
                    'description' => 'Departement seed de demonstration pour la coordination regionale et le suivi institutionnel.',
                    'is_active' => true,
                    'created_at' => now()->subDays(90 - ($index * 3)),
                    'updated_at' => now()->subDays($index),
                ]);
            }
        }
    }

    private function seedAdministrativeData(): array
    {
        $countryIds = DB::table('countries')->pluck('id', 'iso2')->all();
        $regionRows = [];

        foreach ($this->countries as $country) {
            $countryId = $countryIds[$country['iso2']];
            $levels = [];

            foreach ([1, 2, 3] as $idx => $level) {
                $levels[$level] = DB::table('administrative_levels')->insertGetId([
                    'country_id' => $countryId,
                    'level' => $level,
                    'name' => $country['admin_labels'][$idx],
                    'name_local' => $country['admin_labels'][$idx],
                    'description' => 'Niveau administratif de demonstration pour le pays ' . $country['name'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach ($country['regions'] as $regionIndex => $regionName) {
                [$lat, $lng] = $this->pointInsideBBox($country['bbox'], 0.12 + ($regionIndex * 0.01));
                $regionBbox = $this->bboxAround($lat, $lng, 0.55, 0.75);
                $regionId = DB::table('administrative_units')->insertGetId([
                    'country_id' => $countryId,
                    'level_id' => $levels[1],
                    'parent_id' => null,
                    'name' => $regionName,
                    'name_local' => $regionName,
                    'code' => $country['iso2'] . '-R' . str_pad((string) ($regionIndex + 1), 2, '0', STR_PAD_LEFT),
                    'pcode' => $country['iso2'] . '-ADM1-' . str_pad((string) ($regionIndex + 1), 2, '0', STR_PAD_LEFT),
                    'centroid_lat' => $lat,
                    'centroid_lng' => $lng,
                    'area_km2' => random_int(6500, 82000),
                    'population' => random_int(180000, 4500000),
                    'population_year' => 2024,
                    'is_active' => true,
                    'metadata' => json_encode(['geojson' => $this->polygonGeoJson($regionBbox), 'wkt_point' => $this->pointWkt($lng, $lat)], JSON_UNESCAPED_SLASHES),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::statement("UPDATE administrative_units SET boundary = ST_GeomFromText(?, 4326) WHERE id = ?", [$this->bboxPolygonWkt($regionBbox[0], $regionBbox[1], $regionBbox[2], $regionBbox[3]), $regionId]);
                $regionRows[] = ['id' => $regionId, 'country_id' => $countryId, 'country_iso' => $country['iso2'], 'name' => $regionName, 'bbox' => $regionBbox];

                for ($departmentIndex = 0; $departmentIndex < 3; $departmentIndex++) {
                    [$depLat, $depLng] = $this->pointInsideBBox($regionBbox, 0.18 + ($departmentIndex * 0.11));
                    $depBbox = $this->bboxAround($depLat, $depLng, 0.18, 0.22);
                    $departmentName = $regionName . ' ' . ['Nord', 'Centre', 'Sud'][$departmentIndex];
                    $departmentId = DB::table('administrative_units')->insertGetId([
                        'country_id' => $countryId,
                        'level_id' => $levels[2],
                        'parent_id' => $regionId,
                        'name' => $departmentName,
                        'name_local' => $departmentName,
                        'code' => $country['iso2'] . '-D' . str_pad((string) ($regionIndex + 1), 2, '0', STR_PAD_LEFT) . ($departmentIndex + 1),
                        'pcode' => $country['iso2'] . '-ADM2-' . str_pad((string) ($regionIndex + 1), 2, '0', STR_PAD_LEFT) . ($departmentIndex + 1),
                        'centroid_lat' => $depLat,
                        'centroid_lng' => $depLng,
                        'area_km2' => random_int(900, 14000),
                        'population' => random_int(55000, 850000),
                        'population_year' => 2024,
                        'is_active' => true,
                        'metadata' => json_encode(['geojson' => $this->polygonGeoJson($depBbox), 'wkt_point' => $this->pointWkt($depLng, $depLat)], JSON_UNESCAPED_SLASHES),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    DB::statement("UPDATE administrative_units SET boundary = ST_GeomFromText(?, 4326) WHERE id = ?", [$this->bboxPolygonWkt($depBbox[0], $depBbox[1], $depBbox[2], $depBbox[3]), $departmentId]);

                    for ($localityIndex = 0; $localityIndex < 2; $localityIndex++) {
                        $citySeed = $country['cities'][($regionIndex + $departmentIndex + $localityIndex) % count($country['cities'])];
                        [$locLat, $locLng] = $this->pointInsideBBox($depBbox, 0.25 + ($localityIndex * 0.35));
                        $localBbox = $this->bboxAround($locLat, $locLng, 0.045, 0.055);
                        $localityName = $citySeed . ' ' . ['Centre', 'Nord'][($regionIndex + $localityIndex) % 2];
                        $localityId = DB::table('administrative_units')->insertGetId([
                            'country_id' => $countryId,
                            'level_id' => $levels[3],
                            'parent_id' => $departmentId,
                            'name' => $localityName,
                            'name_local' => $localityName,
                            'code' => $country['iso2'] . '-L' . str_pad((string) ($regionIndex + 1), 2, '0', STR_PAD_LEFT) . ($departmentIndex + 1) . ($localityIndex + 1),
                            'pcode' => $country['iso2'] . '-ADM3-' . str_pad((string) ($regionIndex + 1), 2, '0', STR_PAD_LEFT) . ($departmentIndex + 1) . ($localityIndex + 1),
                            'centroid_lat' => $locLat,
                            'centroid_lng' => $locLng,
                            'area_km2' => random_int(30, 1800),
                            'population' => random_int(12000, 220000),
                            'population_year' => 2024,
                            'is_active' => true,
                            'metadata' => json_encode(['geojson' => $this->polygonGeoJson($localBbox), 'wkt_point' => $this->pointWkt($locLng, $locLat)], JSON_UNESCAPED_SLASHES),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        DB::statement("UPDATE administrative_units SET boundary = ST_GeomFromText(?, 4326) WHERE id = ?", [$this->bboxPolygonWkt($localBbox[0], $localBbox[1], $localBbox[2], $localBbox[3]), $localityId]);
                    }
                }
            }
        }

        return ['regions' => $regionRows];
    }

    private function seedUsers(array $organisationIds): array
    {
        $countryIds = DB::table('countries')->pluck('id', 'iso2')->all();
        $orgCountryMap = DB::table('organisations')->pluck('country_id', 'id')->all();
        $roles = Role::pluck('id', 'name')->all();
        $firstNames = ['Rodrigue', 'Emmanuel', 'Amina', 'Helene', 'Prosper', 'Cedric', 'Nadine', 'Michel', 'Brice', 'Solange', 'Mireille', 'Jean', 'Clarisse', 'Patrick', 'Ruth', 'Salomon', 'Marina', 'Anicet', 'Blaise', 'Nicole'];
        $lastNames = ['Nguema', 'Essomba', 'Mabiala', 'Kabongo', 'Itoua', 'Lukasa', 'Ndong', 'Mahamat', 'Moungounga', 'Pinto', 'Ngono', 'Massamba', 'Obiang', 'Makaya', 'Nzaba', 'Tchibinda', 'Minko', 'Ngassa', 'Bikoro', 'Nzeng'];
        $jobTitles = ['Administrateur SIG regional', 'Analyste geospatial', 'Chef de projet infrastructures', 'Specialiste environnement et resilience', 'Responsable suivi RBM', 'Directeur technique', 'Expert donnees territoriales', 'Coordinateur cartographie', 'Charge de partenariat', 'Administrateur DataLake'];
        $records = [];
        $order = ['super-admin', 'admin', 'validator', 'contributor', 'reader'];

        $regionalAccounts = [
            ['Rodrigue', 'Nkeng Essomba', 'r.nkeng@sig-ceeac.org', 'CEEAC', 'super-admin', 'Responsable technique SIG regional'],
            ['Emmanuel', 'Nguema Obame', 'e.nguema@sig-ceeac.org', 'CEEAC', 'admin', 'Directeur plateforme geospatiale'],
            ['Amina', 'Mabiala Tati', 'a.mabiala@sig-ceeac.org', 'COMIFAC', 'validator', 'Experte regionale foret et climat'],
            ['Paul', 'Nzambi Kiala', 'p.nzambi@sig-ceeac.org', 'CEEAC', 'admin', 'Chef de programme integration territoriale'],
            ['Helene', 'Marchand', 'h.marchand@sig-ceeac.org', 'AFD', 'reader', 'Partenaire techniques et financiers'],
            ['James', 'Okoye', 'j.okoye@sig-ceeac.org', 'BAD', 'reader', 'Analyste portefeuille infrastructure'],
            ['Sophie', 'Dumont', 's.dumont@sig-ceeac.org', 'UE', 'reader', 'Responsable cooperation regionale'],
            ['Luc', 'Mbega', 'l.mbega@sig-ceeac.org', 'PNUD', 'validator', 'Expert gouvernance des donnees'],
            ['Fatou', 'Tchindjang', 'f.tchindjang@sig-ceeac.org', 'FAO', 'contributor', 'Specialiste securite alimentaire'],
            ['Claude', 'Okala', 'c.okala@sig-ceeac.org', 'CEEAC', 'contributor', 'Analyste reporting et performance'],
        ];

        foreach ($regionalAccounts as [$first, $last, $email, $org, $role, $title]) {
            $userId = DB::table('users')->insertGetId([
                'name' => $first . ' ' . $last,
                'first_name' => $first,
                'last_name' => $last,
                'email' => $email,
                'email_verified_at' => now(),
                'password' => Hash::make('SIG-CEEAC@2026!'),
                'phone' => '+241060000000',
                'job_title' => $title,
                'organisation_id' => $organisationIds[$org] ?? null,
                'country_id' => null,
                'preferred_language' => 'fr',
                'is_active' => true,
                'last_login_at' => now()->subDays(random_int(0, 20)),
                'avatar_path' => null,
                'remember_token' => Str::random(10),
                'created_at' => now()->subMonths(8),
                'updated_at' => now(),
            ]);

            DB::table('model_has_roles')->insert(['role_id' => $roles[$role], 'model_type' => 'App\\Models\\User', 'model_id' => $userId]);
            $records[] = ['id' => $userId, 'email' => $email, 'role' => $role, 'country_id' => null, 'organisation_id' => $organisationIds[$org] ?? null];
        }

        foreach ($this->countries as $countryIndex => $country) {
            $countryId = $countryIds[$country['iso2']];
            $countryOrgIds = array_values(array_filter($organisationIds, fn($orgId) => ($orgCountryMap[$orgId] ?? null) === $countryId));

            for ($i = 0; $i < 15; $i++) {
                $first = $firstNames[($countryIndex + $i) % count($firstNames)];
                $last = $lastNames[($countryIndex * 2 + $i) % count($lastNames)];
                $role = $order[min(intdiv($i, 3), 4)];
                $email = strtolower(substr($first, 0, 1) . '.' . str_replace(' ', '', $last) . '.' . strtolower($country['iso2']) . $i . '@sig-ceeac.org');
                $organisationId = $countryOrgIds[$i % count($countryOrgIds)] ?? null;
                $userId = DB::table('users')->insertGetId([
                    'name' => $first . ' ' . $last,
                    'first_name' => $first,
                    'last_name' => $last,
                    'email' => $email,
                    'email_verified_at' => now()->subDays(random_int(5, 300)),
                    'password' => Hash::make('SIG-CEEAC@2026!'),
                    'phone' => '+2376' . random_int(10000000, 99999999),
                    'job_title' => $jobTitles[($i + $countryIndex) % count($jobTitles)],
                    'organisation_id' => $organisationId,
                    'country_id' => $countryId,
                    'preferred_language' => in_array($country['official_language'], ['fr', 'pt', 'es'], true) ? $country['official_language'] : 'fr',
                    'is_active' => $i !== 14,
                    'last_login_at' => now()->subDays(random_int(0, 45)),
                    'avatar_path' => null,
                    'remember_token' => Str::random(10),
                    'created_at' => now()->subMonths(random_int(3, 24)),
                    'updated_at' => now(),
                ]);

                DB::table('model_has_roles')->insert(['role_id' => $roles[$role], 'model_type' => 'App\\Models\\User', 'model_id' => $userId]);
                $records[] = ['id' => $userId, 'email' => $email, 'role' => $role, 'country_id' => $countryId, 'organisation_id' => $organisationId];
            }
        }

        return $records;
    }

    private function seedLayers(array $users, array $organisationIds): array
    {
        $categories = DB::table('layer_categories')->get(['id', 'code', 'name']);
        $crsId = DB::table('coordinate_reference_systems')->where('code', 'EPSG:4326')->value('id');
        $sensitivityIds = DB::table('sensitivity_levels')->pluck('id', 'code')->all();
        $countryIds = DB::table('countries')->pluck('id', 'iso2')->all();
        $records = [];

        foreach ($this->countries as $country) {
            $countryId = $countryIds[$country['iso2']];
            $countryUsers = array_values(array_filter($users, fn($user) => $user['country_id'] === $countryId));
            $countryOrgId = $this->firstOrganisationForCountry($organisationIds, $countryId);

            foreach ($categories as $position => $category) {
                $status = ['published', 'validated', 'under_review', 'submitted', 'draft'][$position % 5];
                $isPublic = in_array($status, ['published', 'validated'], true);
                $bbox = $this->countrySubBbox($country['bbox'], ($position % 9) + 1);
                $geometryType = $this->geometryTypeForCategory($category->code);
                $ownerId = $countryUsers[$position % count($countryUsers)]['id'];
                $layerCode = sprintf('LYR-%s-%s-%03d', $country['iso2'], str_replace('-', '', $category->code), $position + 1);
                $layerId = DB::table('sig_layers')->insertGetId([
                    'category_id' => $category->id,
                    'owner_id' => $ownerId,
                    'organisation_id' => $countryOrgId,
                    'crs_id' => $crsId,
                    'sensitivity_level_id' => $isPublic ? ($sensitivityIds['PUBLIC'] ?? null) : ($sensitivityIds['RESTREINT'] ?? null),
                    'code' => $layerCode,
                    'name' => $this->layerNameFor($category->code, $category->name, $country['name']),
                    'name_en' => $this->layerNameFor($category->code, $category->name, $country['name_en']),
                    'abstract' => $this->layerAbstractFor($category->name, $country['name']),
                    'geometry_type' => $geometryType,
                    'source_type' => $this->sourceTypeForCategory($category->code),
                    'status' => $status,
                    'geoserver_workspace' => $isPublic ? 'ceeac' : 'ceeac_national',
                    'geoserver_store' => $isPublic ? 'ceeac_postgis' : 'ceeac_national_postgis',
                    'geoserver_layer' => Str::slug($country['iso2'] . '_' . $category->code . '_' . $position, '_'),
                    'default_style' => $this->styleNameForGeometry($geometryType),
                    'is_public' => $isPublic,
                    'is_queryable' => true,
                    'is_downloadable' => $isPublic || $position % 3 === 0,
                    'min_scale' => 5000,
                    'max_scale' => 2500000,
                    'bbox_min_x' => $bbox[0],
                    'bbox_min_y' => $bbox[1],
                    'bbox_max_x' => $bbox[2],
                    'bbox_max_y' => $bbox[3],
                    'data_date' => now()->subDays(random_int(45, 500))->toDateString(),
                    'last_update_date' => now()->subDays(random_int(0, 120))->toDateString(),
                    'feature_count' => $this->featureCountForGeometry($geometryType, $position),
                    'file_size_bytes' => random_int(4_000_000, 180_000_000),
                    'source_url' => 'https://sig-ceeac.test/demo/layers/' . Str::slug($layerCode),
                    'attributes_schema' => json_encode($this->attributesSchemaFor($geometryType), JSON_UNESCAPED_SLASHES),
                    'style_config' => json_encode(['color' => sprintf('#%06X', mt_rand(0, 0xFFFFFF)), 'opacity' => 0.72], JSON_UNESCAPED_SLASHES),
                    'metadata' => json_encode(['geojson' => $this->sampleGeoJson($geometryType, $bbox), 'image_url' => $this->pickImage($category->code . $country['iso2']), 'country_iso' => $country['iso2']], JSON_UNESCAPED_SLASHES),
                    'validation_notes' => $status === 'validated' ? 'Contenu controle avec les points focaux nationaux.' : null,
                    'validated_by' => in_array($status, ['validated', 'published'], true) ? ($countryUsers[1]['id'] ?? $ownerId) : null,
                    'validated_at' => in_array($status, ['validated', 'published'], true) ? now()->subDays(random_int(5, 80)) : null,
                    'created_at' => now()->subMonths(random_int(2, 18)),
                    'updated_at' => now()->subDays(random_int(0, 60)),
                ]);

                DB::table('layer_country')->insert(['sig_layer_id' => $layerId, 'country_id' => $countryId]);
                $records[] = ['id' => $layerId, 'code' => $layerCode, 'country_id' => $countryId, 'country_iso' => $country['iso2'], 'category_id' => $category->id, 'category_code' => $category->code, 'organisation_id' => $countryOrgId, 'owner_id' => $ownerId, 'status' => $status, 'is_public' => $isPublic];
            }
        }

        foreach (array_slice($categories->all(), 0, 30) as $idx => $category) {
            $selectedCountries = array_slice(array_column($this->countries, 'iso2'), $idx % 5, 3);
            $linkedLayers = array_values(array_filter($records, fn($record) => in_array($record['country_iso'], $selectedCountries, true) && $record['category_code'] === $category->code));
            if ($linkedLayers === []) {
                continue;
            }

            $bbox = $this->mergeCountryBboxes($selectedCountries);
            $ownerId = $linkedLayers[0]['owner_id'];
            $layerId = DB::table('sig_layers')->insertGetId([
                'category_id' => $category->id,
                'owner_id' => $ownerId,
                'organisation_id' => $organisationIds['CEEAC'] ?? null,
                'crs_id' => $crsId,
                'sensitivity_level_id' => $sensitivityIds['PUBLIC'] ?? null,
                'code' => sprintf('LYR-REG-%s-%03d', str_replace('-', '', $category->code), $idx + 1),
                'name' => $category->name . ' regional CEEAC',
                'name_en' => $category->name . ' regional ECCAS',
                'abstract' => 'Couche transfrontaliere regionale consolidee pour la demonstration institutionnelle CEEAC.',
                'geometry_type' => $this->geometryTypeForCategory($category->code),
                'source_type' => $this->sourceTypeForCategory($category->code),
                'status' => 'published',
                'geoserver_workspace' => 'ceeac',
                'geoserver_store' => 'ceeac_postgis',
                'geoserver_layer' => Str::slug('regional_' . $category->code . '_' . $idx, '_'),
                'default_style' => $this->styleNameForGeometry($this->geometryTypeForCategory($category->code)),
                'is_public' => true,
                'is_queryable' => true,
                'is_downloadable' => true,
                'min_scale' => 10000,
                'max_scale' => 4000000,
                'bbox_min_x' => $bbox[0],
                'bbox_min_y' => $bbox[1],
                'bbox_max_x' => $bbox[2],
                'bbox_max_y' => $bbox[3],
                'data_date' => now()->subDays(90)->toDateString(),
                'last_update_date' => now()->subDays(7)->toDateString(),
                'feature_count' => random_int(120, 12000),
                'file_size_bytes' => random_int(12_000_000, 240_000_000),
                'source_url' => 'https://sig-ceeac.test/demo/regional/' . Str::slug($category->code),
                'attributes_schema' => json_encode($this->attributesSchemaFor($this->geometryTypeForCategory($category->code)), JSON_UNESCAPED_SLASHES),
                'style_config' => json_encode(['color' => '#0C5A70', 'opacity' => 0.8], JSON_UNESCAPED_SLASHES),
                'metadata' => json_encode(['geojson' => $this->sampleGeoJson($this->geometryTypeForCategory($category->code), $bbox), 'image_url' => $this->pickImage('regional-' . $category->code), 'countries' => $selectedCountries], JSON_UNESCAPED_SLASHES),
                'validated_by' => $ownerId,
                'validated_at' => now()->subDays(10),
                'created_at' => now()->subMonths(6),
                'updated_at' => now()->subDays(5),
            ]);

            foreach ($selectedCountries as $countryIso) {
                $countryId = DB::table('countries')->where('iso2', $countryIso)->value('id');
                DB::table('layer_country')->insert(['sig_layer_id' => $layerId, 'country_id' => $countryId]);
            }

            $records[] = ['id' => $layerId, 'code' => sprintf('LYR-REG-%s-%03d', str_replace('-', '', $category->code), $idx + 1), 'country_id' => null, 'country_iso' => null, 'category_id' => $category->id, 'category_code' => $category->code, 'organisation_id' => $organisationIds['CEEAC'] ?? null, 'owner_id' => $ownerId, 'status' => 'published', 'is_public' => true];
        }

        $cityCategory = $categories->firstWhere('code', 'ADM-CAP') ?? $categories->first();
        foreach ($this->countries as $country) {
            $countryId = $countryIds[$country['iso2']];
            $countryUsers = array_values(array_filter($users, fn($user) => $user['country_id'] === $countryId));
            $countryOrgId = $this->firstOrganisationForCountry($organisationIds, $countryId);

            foreach ($country['cities'] as $cityIndex => $cityName) {
                $bbox = $this->countrySubBbox($country['bbox'], ($cityIndex % 9) + 1);
                $ownerId = $countryUsers[$cityIndex % count($countryUsers)]['id'];
                $layerCode = sprintf('LYR-CITY-%s-%02d', $country['iso2'], $cityIndex + 1);
                $layerId = DB::table('sig_layers')->insertGetId([
                    'category_id' => $cityCategory->id,
                    'owner_id' => $ownerId,
                    'organisation_id' => $countryOrgId,
                    'crs_id' => $crsId,
                    'sensitivity_level_id' => $sensitivityIds['PUBLIC'] ?? null,
                    'code' => $layerCode,
                    'name' => 'Occupation urbaine de ' . $cityName,
                    'name_en' => 'Urban footprint of ' . $cityName,
                    'abstract' => 'Couche urbaine detaillee pour la ville de ' . $cityName . ' dans le cadre de la demonstration SIG CEEAC.',
                    'geometry_type' => 'POLYGON',
                    'source_type' => 'vector',
                    'status' => 'published',
                    'geoserver_workspace' => 'ceeac_national',
                    'geoserver_store' => 'ceeac_national_postgis',
                    'geoserver_layer' => Str::slug($country['iso2'] . '_city_' . $cityName, '_'),
                    'default_style' => 'polygon-fill',
                    'is_public' => true,
                    'is_queryable' => true,
                    'is_downloadable' => true,
                    'min_scale' => 2000,
                    'max_scale' => 750000,
                    'bbox_min_x' => $bbox[0],
                    'bbox_min_y' => $bbox[1],
                    'bbox_max_x' => $bbox[2],
                    'bbox_max_y' => $bbox[3],
                    'data_date' => now()->subDays(random_int(20, 220))->toDateString(),
                    'last_update_date' => now()->subDays(random_int(0, 45))->toDateString(),
                    'feature_count' => random_int(80, 650),
                    'file_size_bytes' => random_int(3_000_000, 28_000_000),
                    'source_url' => 'https://sig-ceeac.test/demo/cities/' . Str::slug($cityName),
                    'attributes_schema' => json_encode($this->attributesSchemaFor('POLYGON'), JSON_UNESCAPED_SLASHES),
                    'style_config' => json_encode(['color' => '#C45C2C', 'opacity' => 0.66], JSON_UNESCAPED_SLASHES),
                    'metadata' => json_encode([
                        'geojson' => $this->sampleGeoJson('POLYGON', $bbox),
                        'city_name' => $cityName,
                        'country_iso' => $country['iso2'],
                        'image_url' => $this->pickImage($cityName),
                    ], JSON_UNESCAPED_SLASHES),
                    'validated_by' => $ownerId,
                    'validated_at' => now()->subDays(random_int(2, 30)),
                    'created_at' => now()->subMonths(random_int(2, 9)),
                    'updated_at' => now()->subDays(random_int(0, 20)),
                ]);

                DB::table('layer_country')->insert(['sig_layer_id' => $layerId, 'country_id' => $countryId]);
                $records[] = ['id' => $layerId, 'code' => $layerCode, 'country_id' => $countryId, 'country_iso' => $country['iso2'], 'category_id' => $cityCategory->id, 'category_code' => $cityCategory->code, 'organisation_id' => $countryOrgId, 'owner_id' => $ownerId, 'status' => 'published', 'is_public' => true];
            }
        }

        return $records;
    }

    private function seedDatasets(array $users, array $organisationIds, array $layers): array
    {
        $sensitivityIds = DB::table('sensitivity_levels')->pluck('id', 'code')->all();
        $countryById = DB::table('countries')->pluck('iso2', 'id')->all();
        $records = [];
        $formats = ['shapefile', 'geojson', 'gpkg', 'csv', 'xlsx', 'geotiff', 'wms', 'wfs', 'api'];

        foreach (array_values(array_slice($layers, 0, 240)) as $index => $layer) {
            $owner = collect($users)->firstWhere('id', $layer['owner_id']) ?? $users[$index % count($users)];
            $format = $formats[$index % count($formats)];
            $status = ['published', 'validated', 'under_review', 'submitted', 'draft'][$index % 5];
            $accessType = $layer['is_public'] ? 'open' : (($index % 4 === 0) ? 'confidential' : 'restricted');
            $datasetCode = sprintf('DST-%04d', $index + 1);
            $bbox = $this->bboxForLayer($layer['id']);
            $countryIds = $this->countryIdsForLayer($layer['id']);
            $datasetId = DB::table('datasets')->insertGetId([
                'owner_id' => $owner['id'],
                'organisation_id' => $layer['organisation_id'] ?: ($organisationIds['CEEAC'] ?? null),
                'category_id' => $layer['category_id'],
                'sensitivity_level_id' => $accessType === 'open' ? ($sensitivityIds['PUBLIC'] ?? null) : ($sensitivityIds['RESTREINT'] ?? null),
                'code' => $datasetCode,
                'title' => 'Jeu de donnees ' . $layer['code'],
                'description' => "Version exploitable pour l'analyse, le telechargement et l'interoperabilite de la couche {$layer['code']} a l'echelle CEEAC.",
                'format' => $format,
                'status' => $status,
                'access_type' => $accessType,
                'file_path' => 'datasets/' . strtolower($datasetCode) . '.' . ($format === 'api' ? 'json' : $format),
                'file_size_bytes' => random_int(8_000_000, 220_000_000),
                'file_hash' => hash('sha256', $datasetCode),
                'data_start_date' => now()->subYears(random_int(2, 8))->startOfYear()->toDateString(),
                'data_end_date' => now()->subMonths(random_int(0, 10))->toDateString(),
                'publication_date' => in_array($status, ['published', 'validated'], true) ? now()->subDays(random_int(10, 180))->toDateString() : null,
                'source_organisation' => DB::table('organisations')->where('id', $layer['organisation_id'])->value('name'),
                'license' => $accessType === 'open' ? 'CC-BY 4.0' : 'Acces institutionnel CEEAC',
                'language' => 'fr',
                'spatial_resolution_m' => random_int(10, 5000),
                'bbox_min_x' => $bbox[0],
                'bbox_min_y' => $bbox[1],
                'bbox_max_x' => $bbox[2],
                'bbox_max_y' => $bbox[3],
                'version' => 1 + ($index % 3),
                'parent_version_id' => null,
                'download_count' => random_int(25, 1200),
                'view_count' => random_int(40, 3500),
                'validation_notes' => in_array($status, ['validated', 'published'], true) ? 'Metadonnees controlees et coherence spatiale verifiee.' : null,
                'validated_by' => in_array($status, ['validated', 'published'], true) ? $this->validatorUserId($users, $owner['country_id']) : null,
                'validated_at' => in_array($status, ['validated', 'published'], true) ? now()->subDays(random_int(4, 90)) : null,
                'metadata_iso' => json_encode([
                    'lineage' => 'Compilation de sources nationales harmonisees par le secretariat CEEAC.',
                    'topicCategory' => 'planningCadastre',
                    'pointOfContact' => DB::table('organisations')->where('id', $layer['organisation_id'])->value('email'),
                ], JSON_UNESCAPED_SLASHES),
                'metadata' => json_encode([
                    'linked_layer_code' => $layer['code'],
                    'countries' => array_values(array_filter(array_map(fn($id) => $countryById[$id] ?? null, $countryIds))),
                    'dashboard' => [
                        'latest_downloads_30d' => random_int(10, 220),
                        'avg_update_cycle_days' => random_int(15, 120),
                        'completeness_percent' => random_int(78, 99),
                    ],
                    'image_url' => $this->pickImage($datasetCode),
                ], JSON_UNESCAPED_SLASHES),
                'created_at' => now()->subMonths(random_int(2, 20)),
                'updated_at' => now()->subDays(random_int(0, 35)),
            ]);

            foreach ($countryIds as $countryId) {
                DB::table('dataset_country')->insert(['dataset_id' => $datasetId, 'country_id' => $countryId]);
            }
            DB::table('dataset_layer')->insert(['dataset_id' => $datasetId, 'sig_layer_id' => $layer['id']]);

            $records[] = [
                'id' => $datasetId,
                'code' => $datasetCode,
                'owner_id' => $owner['id'],
                'country_ids' => $countryIds,
                'status' => $status,
            ];
        }

        return $records;
    }

    private function seedProjects(array $users, array $organisationIds, array $regions, array $layers): array
    {
        $countryIds = DB::table('countries')->pluck('id', 'iso2')->all();
        $domains = DB::table('thematic_domains')->pluck('id', 'code')->all();
        $layersByCountry = collect($layers)->groupBy('country_iso');
        $records = [];
        $themes = [
            ['domain' => 'TRN', 'title' => 'Programme regional d amenagement des corridors logistiques', 'priority' => 'critical'],
            ['domain' => 'EAU', 'title' => 'Projet d acces a l eau potable en zone rurale', 'priority' => 'high'],
            ['domain' => 'ENE', 'title' => 'Programme d electrification durable et mini reseaux', 'priority' => 'high'],
            ['domain' => 'ENV', 'title' => 'Plan integre de gestion des risques d inondation', 'priority' => 'high'],
            ['domain' => 'FOR', 'title' => 'Initiative de restauration des paysages forestiers', 'priority' => 'medium'],
            ['domain' => 'MIN', 'title' => 'Cadastre minier et transparence des concessions', 'priority' => 'medium'],
            ['domain' => 'AGR', 'title' => 'Programme de modernisation agro pastorale', 'priority' => 'medium'],
            ['domain' => 'CLI', 'title' => 'Observatoire climatique et alerte precoce', 'priority' => 'high'],
            ['domain' => 'INF', 'title' => 'Reseau d infrastructures socioeconomiques prioritaires', 'priority' => 'high'],
            ['domain' => 'BIO', 'title' => 'Conservation des corridors de biodiversite', 'priority' => 'medium'],
        ];

        foreach ($this->countries as $countryIndex => $country) {
            $countryId = $countryIds[$country['iso2']];
            $countryUsers = array_values(array_filter($users, fn($user) => $user['country_id'] === $countryId));
            $countryOrgId = $this->firstOrganisationForCountry($organisationIds, $countryId);
            $countryLayers = $layersByCountry->get($country['iso2'], collect())->values()->all();

            foreach ($themes as $themeIndex => $theme) {
                $lead = $countryUsers[$themeIndex % count($countryUsers)];
                $status = ['active', 'active', 'on_hold', 'completed'][$themeIndex % 4];
                $budget = (float) random_int(5_000_000, 95_000_000);
                $progress = $status === 'completed' ? 100 : ($status === 'on_hold' ? random_int(18, 72) : random_int(22, 94));
                $projectCode = sprintf('PRJ-%s-%03d', $country['iso2'], $themeIndex + 1);
                $linkedLayers = array_slice($countryLayers, $themeIndex % max(count($countryLayers), 1), 3);
                $projectId = DB::table('projects')->insertGetId([
                    'lead_user_id' => $lead['id'],
                    'organisation_id' => $countryOrgId,
                    'domain_id' => $domains[$theme['domain']] ?? null,
                    'code' => $projectCode,
                    'title' => $theme['title'] . ' - ' . $country['name'],
                    'description' => $this->projectDescription($theme['title'], [$country['name']]),
                    'objectives' => implode("\n", $this->projectObjectives($theme['domain'], $country['name'])),
                    'status' => $status,
                    'priority' => $theme['priority'],
                    'start_date' => now()->subMonths(random_int(6, 36))->toDateString(),
                    'end_date' => now()->addMonths(random_int(6, 42))->toDateString(),
                    'budget' => $budget,
                    'currency_code' => 'USD',
                    'is_public' => true,
                    'progress_percent' => $progress,
                    'metadata' => json_encode([
                        'countries' => [$country['iso2']],
                        'financing' => ['BAD', 'BM', 'UE'][($themeIndex + $countryIndex) % 3],
                        'rbm' => $this->rbmIndicators($theme['domain'], $progress),
                        'risk_profile' => $this->riskProfileForCountry($country['iso2']),
                        'image_url' => $this->pickImage($projectCode),
                    ], JSON_UNESCAPED_SLASHES),
                    'created_at' => now()->subMonths(random_int(5, 26)),
                    'updated_at' => now()->subDays(random_int(0, 25)),
                ]);

                DB::table('project_country')->insert(['project_id' => $projectId, 'country_id' => $countryId]);
                foreach ($linkedLayers as $linkedLayer) {
                    DB::table('project_layer')->insert(['project_id' => $projectId, 'sig_layer_id' => $linkedLayer['id']]);
                }
                foreach (array_slice($countryUsers, 0, 3) as $memberIndex => $member) {
                    DB::table('project_members')->insert([
                        'project_id' => $projectId,
                        'user_id' => $member['id'],
                        'role' => ['lead', 'rbm_manager', 'gis_analyst'][$memberIndex],
                        'joined_at' => now()->subMonths(random_int(1, 14)),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $records[] = ['id' => $projectId, 'code' => $projectCode, 'lead_user_id' => $lead['id'], 'country_ids' => [$countryId], 'status' => $status];
            }
        }

        foreach ($regions as $regionIndex => $region) {
            for ($variant = 0; $variant < 3; $variant++) {
                $countryUsers = array_values(array_filter($users, fn($user) => $user['country_id'] === $region['country_id']));
                if ($countryUsers === []) {
                    continue;
                }
                $lead = $countryUsers[$variant % count($countryUsers)];
                $domainCode = ['INF', 'ENV', 'EAU'][($regionIndex + $variant) % 3];
                $status = ['active', 'active', 'on_hold', 'completed'][($regionIndex + $variant) % 4];
                $progress = $status === 'completed' ? 100 : random_int(24, 91);
                $projectCode = sprintf('PRJ-REG-%04d', ($regionIndex * 3) + $variant + 1);
                $projectId = DB::table('projects')->insertGetId([
                    'lead_user_id' => $lead['id'],
                    'organisation_id' => $lead['organisation_id'] ?: ($organisationIds['CEEAC'] ?? null),
                    'domain_id' => $domains[$domainCode] ?? null,
                    'code' => $projectCode,
                    'title' => ['Programme regional de mobilite durable', 'Initiative regionale de resilience climatique', 'Projet integre eau et assainissement'][($regionIndex + $variant) % 3] . ' - ' . $region['name'],
                    'description' => $this->projectDescription($region['name'], [$this->countryNameById($region['country_id'])]),
                    'objectives' => implode("\n", $this->projectObjectives($domainCode, $region['name'])),
                    'status' => $status,
                    'priority' => $variant === 0 ? 'high' : 'medium',
                    'start_date' => now()->subMonths(random_int(4, 22))->toDateString(),
                    'end_date' => now()->addMonths(random_int(8, 36))->toDateString(),
                    'budget' => (float) random_int(2_000_000, 28_000_000),
                    'currency_code' => 'USD',
                    'is_public' => true,
                    'progress_percent' => $progress,
                    'metadata' => json_encode([
                        'region_id' => $region['id'],
                        'region_name' => $region['name'],
                        'rbm' => $this->rbmIndicators($domainCode, $progress),
                        'dashboard' => [
                            'beneficiaries' => random_int(15_000, 650_000),
                            'sites_completed' => random_int(3, 44),
                            'execution_rate' => $progress,
                        ],
                        'image_url' => $this->pickImage($projectCode),
                    ], JSON_UNESCAPED_SLASHES),
                    'created_at' => now()->subMonths(random_int(4, 18)),
                    'updated_at' => now()->subDays(random_int(0, 18)),
                ]);

                DB::table('project_country')->insert(['project_id' => $projectId, 'country_id' => $region['country_id']]);
                foreach (array_slice($layersByCountry->get($region['country_iso'], collect())->values()->all(), $variant, 2) as $linkedLayer) {
                    DB::table('project_layer')->insert(['project_id' => $projectId, 'sig_layer_id' => $linkedLayer['id']]);
                }
                foreach (array_slice($countryUsers, 0, 2) as $memberIndex => $member) {
                    DB::table('project_members')->insert([
                        'project_id' => $projectId,
                        'user_id' => $member['id'],
                        'role' => ['regional_lead', 'monitoring_officer'][$memberIndex],
                        'joined_at' => now()->subMonths(random_int(1, 10)),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $records[] = ['id' => $projectId, 'code' => $projectCode, 'lead_user_id' => $lead['id'], 'country_ids' => [$region['country_id']], 'status' => $status];
            }
        }

        $transboundarySets = [
            ['CM', 'GA', 'CG'], ['CD', 'CG', 'CF'], ['TD', 'CM', 'CF'], ['AO', 'CG', 'CD'],
            ['GQ', 'CM', 'GA'], ['ST', 'AO', 'GA'], ['CM', 'TD'], ['GA', 'CM', 'GQ'],
            ['CF', 'CD', 'TD'], ['AO', 'CD'], ['CG', 'GA', 'CM'], ['ST', 'GQ', 'CM'],
        ];

        foreach ($transboundarySets as $index => $countrySet) {
            $countrySetIds = array_values(array_map(fn($iso) => $countryIds[$iso], $countrySet));
            $leadCandidates = array_values(array_filter($users, fn($user) => in_array($user['country_id'], $countrySetIds, true)));
            $lead = $leadCandidates[$index % count($leadCandidates)];
            $domainCode = ['TRN', 'EAU', 'CLI', 'FOR'][$index % 4];
            $status = ['active', 'active', 'completed', 'on_hold'][$index % 4];
            $progress = $status === 'completed' ? 100 : random_int(30, 88);
            $projectCode = sprintf('PRJ-TBX-%03d', $index + 1);
            $countryNames = array_values(array_map(fn($id) => $this->countryNameById($id), $countrySetIds));
            $projectId = DB::table('projects')->insertGetId([
                'lead_user_id' => $lead['id'],
                'organisation_id' => $organisationIds['CEEAC'] ?? $lead['organisation_id'],
                'domain_id' => $domains[$domainCode] ?? null,
                'code' => $projectCode,
                'title' => 'Initiative transfrontaliere ' . ['corridors logistiques', 'bassins hydrographiques', 'resilience climatique', 'restauration des paysages'][$index % 4] . ' CEEAC',
                'description' => $this->projectDescription('Programme transfrontalier', $countryNames),
                'objectives' => implode("\n", $this->projectObjectives($domainCode, implode(', ', $countryNames))),
                'status' => $status,
                'priority' => 'critical',
                'start_date' => now()->subMonths(random_int(8, 30))->toDateString(),
                'end_date' => now()->addMonths(random_int(10, 40))->toDateString(),
                'budget' => (float) random_int(18_000_000, 160_000_000),
                'currency_code' => 'USD',
                'is_public' => true,
                'progress_percent' => $progress,
                'metadata' => json_encode([
                    'countries' => $countrySet,
                    'financing' => ['BAD', 'BM', 'UE', 'AFD'],
                    'rbm' => $this->rbmIndicators($domainCode, $progress),
                    'dashboard' => [
                        'cross_border_sites' => random_int(4, 25),
                        'kpi_on_track' => random_int(3, 7),
                        'beneficiaries' => random_int(180_000, 2_400_000),
                    ],
                    'image_url' => $this->pickImage($projectCode),
                ], JSON_UNESCAPED_SLASHES),
                'created_at' => now()->subMonths(random_int(6, 30)),
                'updated_at' => now()->subDays(random_int(0, 20)),
            ]);

            foreach ($countrySetIds as $countryId) {
                DB::table('project_country')->insert(['project_id' => $projectId, 'country_id' => $countryId]);
            }
            foreach (array_slice(array_values(array_filter($layers, fn($layer) => in_array($layer['country_id'], $countrySetIds, true) || $layer['country_id'] === null)), 0, 4) as $linkedLayer) {
                DB::table('project_layer')->insert(['project_id' => $projectId, 'sig_layer_id' => $linkedLayer['id']]);
            }
            foreach (array_slice($leadCandidates, 0, 4) as $memberIndex => $member) {
                DB::table('project_members')->insert([
                    'project_id' => $projectId,
                    'user_id' => $member['id'],
                    'role' => ['regional_coordinator', 'country_focal_point', 'gis_specialist', 'rbm_officer'][$memberIndex],
                    'joined_at' => now()->subMonths(random_int(1, 16)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $records[] = ['id' => $projectId, 'code' => $projectCode, 'lead_user_id' => $lead['id'], 'country_ids' => $countrySetIds, 'status' => $status];
        }

        return $records;
    }

    private function seedDocuments(array $users, array $organisationIds, array $projects, array $regions): array
    {
        $records = [];
        $types = ['report', 'map', 'protocol', 'standard', 'guide', 'technical_note', 'dataset_doc', 'legal', 'presentation'];

        foreach (array_values(array_slice($projects, 0, 180)) as $index => $project) {
            $lead = collect($users)->firstWhere('id', $project['lead_user_id']) ?? $users[0];
            $type = $types[$index % count($types)];
            $status = ['published', 'validated', 'under_review', 'submitted', 'draft'][$index % 5];
            $accessType = in_array($status, ['published', 'validated'], true) ? 'open' : 'restricted';
            $projectRow = DB::table('projects')->where('id', $project['id'])->first();
            $documentId = DB::table('documents')->insertGetId([
                'uploaded_by' => $lead['id'],
                'organisation_id' => $lead['organisation_id'] ?: ($organisationIds['CEEAC'] ?? null),
                'project_id' => $project['id'],
                'domain_id' => $projectRow?->domain_id,
                'title' => $this->documentTitleFor($type, $projectRow?->title ?? $project['code']),
                'reference' => sprintf('DOC-%s-%03d', date('Y'), $index + 1),
                'description' => "Document de reference produit pour le projet {$project['code']} avec contenu exploitable en demonstration, suivi et gouvernance.",
                'type' => $type,
                'status' => $status,
                'access_type' => $accessType,
                'file_path' => 'documents/' . strtolower($project['code']) . '-' . $type . '.pdf',
                'file_name' => Str::slug(($projectRow?->title ?? $project['code']) . '-' . $type) . '.pdf',
                'file_mime' => 'application/pdf',
                'file_size_bytes' => random_int(500_000, 18_000_000),
                'file_hash' => hash('sha256', 'document-' . $project['code'] . '-' . $index),
                'language' => 'fr',
                'document_date' => now()->subDays(random_int(15, 260))->toDateString(),
                'publication_date' => in_array($status, ['published', 'validated'], true) ? now()->subDays(random_int(4, 180))->toDateString() : null,
                'author' => $lead['email'],
                'version' => 1 + ($index % 2),
                'parent_version_id' => null,
                'download_count' => random_int(8, 580),
                'view_count' => random_int(20, 1400),
                'validation_notes' => in_array($status, ['published', 'validated'], true) ? 'Conforme au gabarit documentaire et valide pour diffusion.' : null,
                'validated_by' => in_array($status, ['published', 'validated'], true) ? $this->validatorUserId($users, $lead['country_id']) : null,
                'validated_at' => in_array($status, ['published', 'validated'], true) ? now()->subDays(random_int(2, 45)) : null,
                'metadata' => json_encode([
                    'summary' => [
                        'pages' => random_int(12, 160),
                        'annexes' => random_int(1, 8),
                        'maps' => random_int(1, 14),
                    ],
                    'image_url' => $this->pickImage('doc-' . $project['code']),
                    'region_hint' => $regions[$index % count($regions)]['name'] ?? null,
                ], JSON_UNESCAPED_SLASHES),
                'created_at' => now()->subMonths(random_int(1, 18)),
                'updated_at' => now()->subDays(random_int(0, 18)),
            ]);

            foreach ($project['country_ids'] as $countryId) {
                DB::table('document_country')->insert(['document_id' => $documentId, 'country_id' => $countryId]);
            }

            $records[] = ['id' => $documentId, 'project_id' => $project['id'], 'uploaded_by' => $lead['id'], 'status' => $status];
        }

        return $records;
    }

    private function seedGeoServer(array $layers): void
    {
        $workspaceIds = [];
        foreach ([['name' => 'ceeac', 'default' => true], ['name' => 'ceeac_national', 'default' => false], ['name' => 'ceeac_secure', 'default' => false]] as $workspace) {
            $workspaceIds[$workspace['name']] = DB::table('geoserver_workspaces')->insertGetId([
                'name' => $workspace['name'],
                'namespace_uri' => 'https://sig-ceeac.org/geoserver/' . $workspace['name'],
                'description' => 'Workspace GeoServer de demonstration pour les services cartographiques CEEAC.',
                'is_default' => $workspace['default'],
                'is_active' => true,
                'last_sync_at' => now()->subMinutes(random_int(5, 240)),
                'created_at' => now()->subMonths(6),
                'updated_at' => now(),
            ]);
        }

        foreach ([['workspace' => 'ceeac', 'name' => 'ceeac_postgis'], ['workspace' => 'ceeac_national', 'name' => 'ceeac_national_postgis'], ['workspace' => 'ceeac_secure', 'name' => 'ceeac_secure_postgis']] as $store) {
            DB::table('geoserver_stores')->insert([
                'workspace_id' => $workspaceIds[$store['workspace']],
                'name' => $store['name'],
                'type' => 'PostGIS',
                'connection_string' => 'host=127.0.0.1 dbname=sig_ceeac schema=public',
                'is_active' => true,
                'created_at' => now()->subMonths(6),
                'updated_at' => now(),
            ]);
        }

        foreach (array_values(array_filter($layers, fn($layer) => in_array($layer['status'], ['published', 'validated'], true))) as $index => $layer) {
            $workspace = $layer['is_public'] ? 'ceeac' : 'ceeac_secure';
            foreach (['WMS', 'WFS'] as $serviceType) {
                DB::table('ogc_services')->insert([
                    'sig_layer_id' => $layer['id'],
                    'workspace_id' => $workspaceIds[$workspace],
                    'service_type' => $serviceType,
                    'service_url' => 'https://sig-ceeac.test/geoserver/' . $workspace . '/ows',
                    'layer_name' => $layer['code'],
                    'style_name' => $serviceType === 'WMS' ? 'default' : null,
                    'is_active' => true,
                    'published_at' => now()->subDays(random_int(5, 180)),
                    'last_sync_at' => now()->subMinutes(random_int(10, 600)),
                    'capabilities' => json_encode([
                        'format' => $serviceType === 'WMS' ? ['image/png', 'application/json'] : ['application/json', 'shape-zip'],
                        'queryable' => true,
                        'maxFeatures' => 10000 + ($index * 10),
                    ], JSON_UNESCAPED_SLASHES),
                    'created_at' => now()->subMonths(5),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function seedMapViews(array $users, array $layers): void
    {
        $publicLayers = array_values(array_filter($layers, fn($layer) => $layer['is_public']));

        foreach (range(1, 45) as $index) {
            $country = $this->countries[($index - 1) % count($this->countries)];
            [$lat, $lng] = $country['center'];
            $selectedLayers = array_slice($publicLayers, (($index - 1) * 3) % max(count($publicLayers), 1), 4);
            DB::table('map_views')->insert([
                'created_by' => $users[($index - 1) % count($users)]['id'],
                'name' => 'Vue cartographique ' . $country['name'] . ' ' . str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                'description' => 'Configuration de carte prete pour la demonstration, combinee avec indicateurs et couches de reference.',
                'center_lat' => $lat,
                'center_lng' => $lng,
                'zoom_level' => random_int(5, 9),
                'layer_config' => json_encode(array_map(fn($layer) => ['layer_id' => $layer['id'], 'visible' => true, 'opacity' => 0.8], $selectedLayers), JSON_UNESCAPED_SLASHES),
                'basemap_config' => json_encode(['provider' => ['OpenStreetMap', 'Carto', 'Esri'][($index - 1) % 3], 'labels' => true], JSON_UNESCAPED_SLASHES),
                'is_public' => $index % 3 !== 0,
                'is_default' => $index <= 3,
                'view_count' => random_int(40, 2400),
                'created_at' => now()->subMonths(random_int(1, 8)),
                'updated_at' => now()->subDays(random_int(0, 20)),
            ]);
        }
    }

    private function seedUserLayerPermissions(array $users, array $layers): void
    {
        $restrictedLayers = array_values(array_filter($layers, fn($layer) => ! $layer['is_public']));
        foreach (array_slice($restrictedLayers, 0, 120) as $index => $layer) {
            $user = $users[($index * 2) % count($users)];
            DB::table('user_layer_permissions')->insert([
                'user_id' => $user['id'],
                'sig_layer_id' => $layer['id'],
                'can_view' => true,
                'can_download' => $index % 3 !== 0,
                'can_edit' => in_array($user['role'], ['super-admin', 'admin', 'validator'], true),
                'granted_at' => now()->subDays(random_int(4, 120)),
                'granted_by' => $this->adminUserId($users),
                'expires_at' => $index % 5 === 0 ? now()->addMonths(random_int(2, 12)) : null,
            ]);
        }
    }

    private function seedWorkflowHistories(array $users, array $layers, array $datasets, array $documents, array $projects): void
    {
        $entries = [];
        foreach ($layers as $index => $layer) {
            $entries = array_merge($entries, $this->buildWorkflowEntries('App\\Models\\SigLayer', $layer['id'], $users[$index % count($users)]['id'], ['draft', 'submitted', 'under_review', $layer['status']]));
        }
        foreach ($datasets as $index => $dataset) {
            $entries = array_merge($entries, $this->buildWorkflowEntries('App\\Models\\Dataset', $dataset['id'], $users[$index % count($users)]['id'], ['draft', 'submitted', 'under_review', $dataset['status']]));
        }
        foreach ($documents as $index => $document) {
            $entries = array_merge($entries, $this->buildWorkflowEntries('App\\Models\\Document', $document['id'], $users[$index % count($users)]['id'], ['draft', 'submitted', 'under_review', $document['status']]));
        }
        foreach ($projects as $index => $project) {
            $entries = array_merge($entries, $this->buildWorkflowEntries('App\\Models\\Project', $project['id'], $users[$index % count($users)]['id'], ['draft', 'active', $project['status']]));
        }

        foreach (array_chunk($entries, 500) as $chunk) {
            DB::table('workflow_histories')->insert($chunk);
        }
    }

    private function seedLogs(array $users, array $datasets, array $documents): void
    {
        $downloadRows = [];
        foreach (range(1, 1800) as $index) {
            $user = $users[($index - 1) % count($users)];
            $target = $index % 3 === 0
                ? ['type' => 'App\\Models\\Document', 'id' => $documents[($index - 1) % count($documents)]['id']]
                : ['type' => 'App\\Models\\Dataset', 'id' => $datasets[($index - 1) % count($datasets)]['id']];
            $downloadRows[] = [
                'downloadable_type' => $target['type'],
                'downloadable_id' => $target['id'],
                'user_id' => $user['id'],
                'ip_address' => '197.157.' . random_int(1, 220) . '.' . random_int(1, 220),
                'user_agent' => 'Mozilla/5.0 SIG-CEEAC Demo Client',
                'downloaded_at' => now()->subDays(random_int(0, 180))->subMinutes(random_int(0, 1440)),
            ];
        }
        foreach (array_chunk($downloadRows, 500) as $chunk) {
            DB::table('download_logs')->insert($chunk);
        }

        $apiRows = [];
        $endpoints = ['/api/layers', '/api/projects', '/api/datasets', '/api/maps/public', '/api/reports/rbm'];
        $methods = ['GET', 'GET', 'GET', 'POST', 'GET'];
        foreach (range(1, 1200) as $index) {
            $user = $users[($index - 1) % count($users)];
            $apiRows[] = [
                'user_id' => $user['id'],
                'endpoint' => $endpoints[($index - 1) % count($endpoints)],
                'method' => $methods[($index - 1) % count($methods)],
                'response_code' => $index % 20 === 0 ? 500 : ($index % 11 === 0 ? 403 : 200),
                'ip_address' => '41.202.' . random_int(1, 220) . '.' . random_int(1, 220),
                'response_time_ms' => random_int(45, 1400),
                'accessed_at' => now()->subDays(random_int(0, 120))->subMinutes(random_int(0, 1440)),
            ];
        }
        foreach (array_chunk($apiRows, 500) as $chunk) {
            DB::table('api_access_logs')->insert($chunk);
        }
    }

    private function seedAudits(array $users, array $layers, array $datasets, array $documents, array $projects): void
    {
        $rows = [];
        $sources = [
            ['type' => 'App\\Models\\SigLayer', 'items' => array_slice($layers, 0, 400)],
            ['type' => 'App\\Models\\Dataset', 'items' => array_slice($datasets, 0, 240)],
            ['type' => 'App\\Models\\Document', 'items' => array_slice($documents, 0, 180)],
            ['type' => 'App\\Models\\Project', 'items' => array_slice($projects, 0, 324)],
        ];

        foreach ($sources as $source) {
            foreach ($source['items'] as $index => $item) {
                $user = $users[$index % count($users)];
                $rows[] = [
                    'user_type' => 'App\\Models\\User',
                    'user_id' => $user['id'],
                    'event' => $index % 4 === 0 ? 'created' : ($index % 4 === 1 ? 'updated' : 'accessed'),
                    'auditable_type' => $source['type'],
                    'auditable_id' => $item['id'],
                    'old_values' => json_encode(['status' => 'draft'], JSON_UNESCAPED_SLASHES),
                    'new_values' => json_encode(['status' => $item['status'] ?? 'active'], JSON_UNESCAPED_SLASHES),
                    'url' => '/demo/' . strtolower(class_basename($source['type'])) . '/' . $item['id'],
                    'ip_address' => '102.64.' . random_int(1, 220) . '.' . random_int(1, 220),
                    'user_agent' => 'SIG-CEEAC Audit Seeder',
                    'tags' => 'demo,seeder',
                    'created_at' => now()->subDays(random_int(0, 150))->subMinutes(random_int(0, 1440)),
                    'updated_at' => now(),
                ];
            }
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('audits')->insert($chunk);
        }
    }

    private function firstOrganisationForCountry(array $organisationIds, int $countryId): ?int
    {
        return DB::table('organisations')
            ->where('country_id', $countryId)
            ->orderBy('id')
            ->value('id') ?: ($organisationIds['CEEAC'] ?? null);
    }

    private function geometryTypeForCategory(string $code): string
    {
        return match (true) {
            str_contains($code, 'ROU'), str_contains($code, 'FER'), str_contains($code, 'FLV'), str_contains($code, 'COR'), str_contains($code, 'RES'), str_contains($code, 'CNI') => 'LINESTRING',
            str_contains($code, 'AIR'), str_contains($code, 'POR'), str_contains($code, 'CAP'), str_contains($code, 'INF'), str_contains($code, 'OBS'), str_contains($code, 'GIS') => 'POINT',
            default => 'POLYGON',
        };
    }

    private function sourceTypeForCategory(string $code): string
    {
        return match (true) {
            str_contains($code, 'OBS'), str_contains($code, 'PLV') => 'geojson',
            str_contains($code, 'MNT'), str_contains($code, 'GEO') => 'raster',
            str_contains($code, 'AIR'), str_contains($code, 'POR'), str_contains($code, 'CAP') => 'geojson',
            default => 'vector',
        };
    }

    private function layerNameFor(string $categoryCode, string $categoryName, string $countryName): string
    {
        return match ($categoryCode) {
            'TRN-ROU' => 'Reseau routier national - ' . $countryName,
            'TRN-AIR' => 'Aeroports et aerodromes - ' . $countryName,
            'OCD-POR' => 'Ports et terminaux fluvio-maritimes - ' . $countryName,
            'ENE-HYD' => 'Amenagements hydroelectriques - ' . $countryName,
            'ENV-INO' => 'Zones exposees aux inondations - ' . $countryName,
            'CLI-SEC' => 'Zones de secheresse recurrente - ' . $countryName,
            'FOR-DEF' => 'Fronts de deforestation - ' . $countryName,
            default => $categoryName . ' - ' . $countryName,
        };
    }

    private function layerAbstractFor(string $categoryName, string $countryName): string
    {
        return "Couche thematique de {$categoryName} consolidee pour {$countryName}, prete pour les cartes interactives, le reporting RBM et les analyses multi-pays.";
    }

    private function styleNameForGeometry(string $geometryType): string
    {
        return match ($geometryType) {
            'POINT' => 'point-symbol',
            'LINESTRING' => 'line-stroke',
            default => 'polygon-fill',
        };
    }

    private function featureCountForGeometry(string $geometryType, int $position): int
    {
        return match ($geometryType) {
            'POINT' => 150 + ($position * 8),
            'LINESTRING' => 90 + ($position * 5),
            default => 40 + ($position * 3),
        };
    }

    private function attributesSchemaFor(string $geometryType): array
    {
        $base = [
            ['name' => 'code', 'type' => 'string'],
            ['name' => 'name', 'type' => 'string'],
            ['name' => 'status', 'type' => 'string'],
            ['name' => 'country_iso', 'type' => 'string'],
        ];

        return match ($geometryType) {
            'POINT' => array_merge($base, [['name' => 'capacity', 'type' => 'integer'], ['name' => 'operator', 'type' => 'string']]),
            'LINESTRING' => array_merge($base, [['name' => 'length_km', 'type' => 'decimal'], ['name' => 'surface', 'type' => 'string']]),
            default => array_merge($base, [['name' => 'area_km2', 'type' => 'decimal'], ['name' => 'classification', 'type' => 'string']]),
        };
    }

    private function sampleGeoJson(string $geometryType, array $bbox): array
    {
        return match ($geometryType) {
            'POINT' => ['type' => 'FeatureCollection', 'features' => [['type' => 'Feature', 'geometry' => ['type' => 'Point', 'coordinates' => [$bbox[0] + (($bbox[2] - $bbox[0]) / 2), $bbox[1] + (($bbox[3] - $bbox[1]) / 2)]], 'properties' => ['name' => 'Point demo']]]],
            'LINESTRING' => ['type' => 'FeatureCollection', 'features' => [['type' => 'Feature', 'geometry' => ['type' => 'LineString', 'coordinates' => [[$bbox[0], $bbox[1]], [$bbox[2], $bbox[3]]]], 'properties' => ['name' => 'Line demo']]]],
            default => ['type' => 'FeatureCollection', 'features' => [['type' => 'Feature', 'geometry' => $this->polygonGeoJson($bbox), 'properties' => ['name' => 'Polygon demo']]]],
        };
    }

    private function polygonGeoJson(array $bbox): array
    {
        return [
            'type' => 'Polygon',
            'coordinates' => [[
                [$bbox[0], $bbox[1]],
                [$bbox[2], $bbox[1]],
                [$bbox[2], $bbox[3]],
                [$bbox[0], $bbox[3]],
                [$bbox[0], $bbox[1]],
            ]],
        ];
    }

    private function bboxAround(float $lat, float $lng, float $latOffset, float $lngOffset): array
    {
        return [$lng - $lngOffset, $lat - $latOffset, $lng + $lngOffset, $lat + $latOffset];
    }

    private function pointInsideBBox(array $bbox, float $ratio = 0.5): array
    {
        $lat = $bbox[1] + (($bbox[3] - $bbox[1]) * min(max($ratio, 0.1), 0.9));
        $lng = $bbox[0] + (($bbox[2] - $bbox[0]) * min(max(1 - $ratio, 0.1), 0.9));

        return [round($lat, 6), round($lng, 6)];
    }

    private function countrySubBbox(array $bbox, int $slot): array
    {
        $slot = max(1, min(9, $slot));
        $col = ($slot - 1) % 3;
        $row = intdiv($slot - 1, 3);
        $width = ($bbox[2] - $bbox[0]) / 3;
        $height = ($bbox[3] - $bbox[1]) / 3;
        $minLng = $bbox[0] + ($col * $width);
        $minLat = $bbox[1] + ($row * $height);
        $maxLng = $minLng + ($width * 0.92);
        $maxLat = $minLat + ($height * 0.92);

        return [round($minLng, 6), round($minLat, 6), round($maxLng, 6), round($maxLat, 6)];
    }

    private function mergeCountryBboxes(array $countryIsos): array
    {
        $boxes = array_map(function ($iso) {
            $country = collect($this->countries)->firstWhere('iso2', $iso);

            return $country['bbox'];
        }, $countryIsos);

        return [
            min(array_column($boxes, 0)),
            min(array_column($boxes, 1)),
            max(array_column($boxes, 2)),
            max(array_column($boxes, 3)),
        ];
    }

    private function bboxPolygonWkt(float $minLng, float $minLat, float $maxLng, float $maxLat): string
    {
        return sprintf('POLYGON((%F %F, %F %F, %F %F, %F %F, %F %F))', $minLng, $minLat, $maxLng, $minLat, $maxLng, $maxLat, $minLng, $maxLat, $minLng, $minLat);
    }

    private function pointWkt(float $lng, float $lat): string
    {
        return sprintf('POINT(%F %F)', $lng, $lat);
    }

    private function pickImage(string $key): string
    {
        return $this->regionalImages[abs(crc32($key)) % count($this->regionalImages)];
    }

    private function bboxForLayer(int $layerId): array
    {
        $layer = DB::table('sig_layers')->where('id', $layerId)->first(['bbox_min_x', 'bbox_min_y', 'bbox_max_x', 'bbox_max_y']);

        return [(float) $layer->bbox_min_x, (float) $layer->bbox_min_y, (float) $layer->bbox_max_x, (float) $layer->bbox_max_y];
    }

    private function countryIdsForLayer(int $layerId): array
    {
        return DB::table('layer_country')->where('sig_layer_id', $layerId)->pluck('country_id')->all();
    }

    private function validatorUserId(array $users, ?int $countryId): ?int
    {
        foreach ($users as $user) {
            if ($user['country_id'] === $countryId && in_array($user['role'], ['validator', 'admin', 'super-admin'], true)) {
                return $user['id'];
            }
        }

        return $this->adminUserId($users);
    }

    private function adminUserId(array $users): ?int
    {
        foreach ($users as $user) {
            if (in_array($user['role'], ['super-admin', 'admin'], true)) {
                return $user['id'];
            }
        }

        return $users[0]['id'] ?? null;
    }

    private function projectDescription(string $title, array $countries): string
    {
        return $title . ' couvrant ' . implode(', ', $countries) . ", avec composantes SIG, suivi de performance, financement multi-bailleurs et gouvernance institutionnelle regionale.";
    }

    private function projectObjectives(string $domainCode, string $scope): array
    {
        return match ($domainCode) {
            'TRN' => ["Reduire les temps de parcours sur {$scope}.", "Fiabiliser les chaines logistiques et les postes frontaliers.", "Ameliorer le suivi cartographique des infrastructures prioritaires."],
            'EAU' => ["Etendre l'acces durable a l'eau potable sur {$scope}.", "Securiser les captages et reseaux prioritaires.", "Mesurer les gains de couverture via tableaux de bord RBM."],
            'ENV' => ["Cartographier les zones d'exposition majeures sur {$scope}.", "Renforcer la prevention des inondations et de l'erosion.", "Outiller les cellules nationales de gestion des risques."],
            'CLI' => ["Ameliorer l'alerte precoce sur {$scope}.", "Suivre les anomalies climatiques et leurs impacts.", "Partager des indicateurs harmonises entre Etats membres."],
            default => ["Structurer l'intervention sectorielle sur {$scope}.", "Renforcer les donnees de pilotage et la coordination.", "Documenter les resultats et les impacts pour les bailleurs."],
        };
    }

    private function rbmIndicators(string $domainCode, int $progress): array
    {
        return [
            ['name' => 'Taux d execution physique', 'unit' => '%', 'baseline' => 0, 'target' => 100, 'actual' => $progress, 'status' => $progress >= 75 ? 'on_track' : ($progress >= 45 ? 'watch' : 'delayed')],
            ['name' => 'Beneficiaires directs', 'unit' => 'persons', 'baseline' => 0, 'target' => random_int(50_000, 1_500_000), 'actual' => random_int(20_000, 1_000_000), 'status' => $progress >= 60 ? 'on_track' : 'watch'],
            [
                'name' => match ($domainCode) {
                    'TRN' => 'Kilometres de corridors rehabilites',
                    'EAU' => 'Points d eau fonctionnels',
                    'ENV' => 'Sites de risque couverts',
                    'CLI' => 'Stations d observation actives',
                    default => 'Livrables institutionnels valides',
                },
                'unit' => in_array($domainCode, ['TRN'], true) ? 'km' : 'count',
                'baseline' => 0,
                'target' => match ($domainCode) {
                    'TRN' => random_int(120, 1400),
                    'EAU' => random_int(40, 600),
                    'ENV' => random_int(10, 150),
                    'CLI' => random_int(12, 95),
                    default => random_int(5, 30),
                },
                'actual' => match ($domainCode) {
                    'TRN' => random_int(40, 1000),
                    'EAU' => random_int(15, 420),
                    'ENV' => random_int(4, 100),
                    'CLI' => random_int(5, 72),
                    default => random_int(2, 24),
                },
                'status' => $progress >= 55 ? 'on_track' : 'delayed',
            ],
            ['name' => 'Taux de decaissement', 'unit' => '%', 'baseline' => 0, 'target' => 100, 'actual' => max(12, min(100, $progress + random_int(-8, 10))), 'status' => $progress >= 65 ? 'on_track' : 'watch'],
        ];
    }

    private function riskProfileForCountry(string $iso): array
    {
        return match ($iso) {
            'CD', 'CG' => ['principal' => 'Inondation', 'secondary' => 'Erosion fluviale', 'severity' => 'high'],
            'TD' => ['principal' => 'Secheresse', 'secondary' => 'Stress hydrique', 'severity' => 'high'],
            'GA' => ['principal' => 'Deforestation', 'secondary' => 'Erosion cotiere', 'severity' => 'medium'],
            default => ['principal' => 'Pression environnementale', 'secondary' => 'Vulnerabilite climatique', 'severity' => 'medium'],
        };
    }

    private function countryNameById(int $countryId): string
    {
        return (string) DB::table('countries')->where('id', $countryId)->value('name');
    }

    private function documentTitleFor(string $type, string $projectTitle): string
    {
        return match ($type) {
            'report' => 'Rapport de progression - ' . $projectTitle,
            'map' => 'Atlas cartographique - ' . $projectTitle,
            'protocol' => 'Protocole de mise en oeuvre - ' . $projectTitle,
            'standard' => 'Norme de production geospatiale - ' . $projectTitle,
            'guide' => 'Guide operationnel - ' . $projectTitle,
            'technical_note' => 'Note technique - ' . $projectTitle,
            'dataset_doc' => 'Notice de metadonnees - ' . $projectTitle,
            'legal' => 'Acte cadre - ' . $projectTitle,
            default => 'Presentation institutionnelle - ' . $projectTitle,
        };
    }

    private function buildWorkflowEntries(string $type, int $id, int $userId, array $statuses): array
    {
        $rows = [];
        $statuses = array_values(array_unique($statuses));
        foreach ($statuses as $index => $status) {
            $rows[] = [
                'workflowable_type' => $type,
                'workflowable_id' => $id,
                'user_id' => $userId,
                'from_status' => $index === 0 ? null : $statuses[$index - 1],
                'to_status' => $status,
                'comment' => 'Transition alimentee automatiquement pour la demonstration du workflow.',
                'transitioned_at' => now()->subDays(max(1, count($statuses) - $index))->subMinutes(random_int(10, 900)),
            ];
        }

        return $rows;
    }
}

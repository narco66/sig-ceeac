<?php

namespace Database\Seeders;

use Database\Seeders\Support\CeeacDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SigLayersSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = DB::table('layer_categories')->pluck('id', 'code');
        $organisationIds = DB::table('organisations')->pluck('id', 'acronym');
        $countryIds = DB::table('countries')->pluck('id', 'iso2');
        $crsId = DB::table('coordinate_reference_systems')->where('code', 'EPSG:4326')->value('id');
        $publicSensitivityId = DB::table('sensitivity_levels')->where('code', 'PUBLIC')->value('id');
        $restrictedSensitivityId = DB::table('sensitivity_levels')->where('code', 'RESTREINT')->value('id')
            ?? DB::table('sensitivity_levels')->where('code', 'RESTREINT')->value('id');
        $owners = DB::table('users')->pluck('id', 'email');
        $workspaceIds = DB::table('geoserver_workspaces')->pluck('id', 'name');

        $layers = [
            ['code' => 'ADM-LIM-CEEAC-01', 'name' => 'Limites nationales CEEAC', 'category' => 'ADM-LIM', 'organisation' => 'CEEAC', 'owner' => 'r.nkeng@sig-ceeac.org', 'countries' => array_keys(CeeacDemoData::countries()), 'status' => 'published', 'public' => true, 'geometry' => 'MULTIPOLYGON'],
            ['code' => 'ADM-LIM-CEEAC-02', 'name' => 'Decoupages administratifs niveau 1', 'category' => 'ADM-LIM', 'organisation' => 'CEEAC', 'owner' => 'r.nkeng@sig-ceeac.org', 'countries' => array_keys(CeeacDemoData::countries()), 'status' => 'published', 'public' => true, 'geometry' => 'MULTIPOLYGON'],
            ['code' => 'ADM-CAP-CEEAC-01', 'name' => 'Capitales et villes principales CEEAC', 'category' => 'ADM-CAP', 'organisation' => 'CEEAC', 'owner' => 'e.nguema@sig-ceeac.org', 'countries' => array_keys(CeeacDemoData::countries()), 'status' => 'published', 'public' => true, 'geometry' => 'POINT'],
            ['code' => 'TRN-ROU-CEEAC-01', 'name' => 'Reseau routier principal Afrique centrale', 'category' => 'TRN-ROU', 'organisation' => 'CEEAC', 'owner' => 'jp.mvondo@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'TD'], 'status' => 'published', 'public' => true, 'geometry' => 'LINESTRING'],
            ['code' => 'TRN-COR-CEEAC-01', 'name' => 'Corridors prioritaires CEEAC', 'category' => 'TRN-COR', 'organisation' => 'CEEAC', 'owner' => 'jp.mvondo@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'TD', 'AO'], 'status' => 'published', 'public' => true, 'geometry' => 'LINESTRING'],
            ['code' => 'TRN-AIR-CEEAC-01', 'name' => 'Aeroports internationaux et regionaux', 'category' => 'TRN-AIR', 'organisation' => 'CEEAC', 'owner' => 'e.nguema@sig-ceeac.org', 'countries' => array_keys(CeeacDemoData::countries()), 'status' => 'published', 'public' => true, 'geometry' => 'POINT'],
            ['code' => 'TRN-MAR-CEEAC-01', 'name' => 'Ports maritimes et fluviaux strategiques', 'category' => 'TRN-MAR', 'organisation' => 'CEEAC', 'owner' => 'jp.mvondo@sig-ceeac.org', 'countries' => ['AO', 'CM', 'CG', 'CD', 'GA', 'GQ', 'ST'], 'status' => 'published', 'public' => true, 'geometry' => 'POINT'],
            ['code' => 'EAU-FLV-CEEAC-01', 'name' => 'Reseau hydrographique principal', 'category' => 'EAU-FLV', 'organisation' => 'CEEAC', 'owner' => 'l.ateba@sig-ceeac.org', 'countries' => array_keys(CeeacDemoData::countries()), 'status' => 'published', 'public' => true, 'geometry' => 'LINESTRING'],
            ['code' => 'EAU-BAS-CEEAC-01', 'name' => 'Bassins versants structurants', 'category' => 'EAU-BAS', 'organisation' => 'CEEAC', 'owner' => 'l.ateba@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'TD'], 'status' => 'published', 'public' => true, 'geometry' => 'MULTIPOLYGON'],
            ['code' => 'EAU-LAC-TD-01', 'name' => 'Evolution du Lac Tchad', 'category' => 'EAU-LAC', 'organisation' => 'ABLT-TD', 'owner' => 's.mahamat@sig-ceeac.org', 'countries' => ['TD', 'CM'], 'status' => 'published', 'public' => true, 'geometry' => 'MULTIPOLYGON'],
            ['code' => 'EAU-ZHU-CEEAC-01', 'name' => 'Zones humides majeures', 'category' => 'EAU-ZHU', 'organisation' => 'COMIFAC', 'owner' => 'p.assoumou@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA'], 'status' => 'published', 'public' => true, 'geometry' => 'MULTIPOLYGON'],
            ['code' => 'FOR-DEN-CEEAC-01', 'name' => 'Couverture forestiere du bassin du Congo', 'category' => 'FOR-DEN', 'organisation' => 'COMIFAC', 'owner' => 't.eboumbou@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'GQ'], 'status' => 'published', 'public' => true, 'geometry' => 'MULTIPOLYGON'],
            ['code' => 'FOR-PRO-CEEAC-01', 'name' => 'Aires protegees et paysages transfrontaliers', 'category' => 'FOR-PRO', 'organisation' => 'COMIFAC', 'owner' => 'p.assoumou@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'GQ', 'RW'], 'status' => 'published', 'public' => true, 'geometry' => 'MULTIPOLYGON'],
            ['code' => 'FOR-DEF-CEEAC-01', 'name' => 'Deforestation 2001-2024', 'category' => 'FOR-DEF', 'organisation' => 'COMIFAC', 'owner' => 'i.lubamba@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'GQ'], 'status' => 'validated', 'public' => false, 'geometry' => 'MULTIPOLYGON'],
            ['code' => 'ENE-HYD-CEEAC-01', 'name' => 'Amenagements hydroelectriques structurants', 'category' => 'ENE-HYD', 'organisation' => 'CEEAC', 'owner' => 'a.kabongo@sig-ceeac.org', 'countries' => ['CM', 'CG', 'CD', 'GA', 'AO'], 'status' => 'published', 'public' => true, 'geometry' => 'POINT'],
            ['code' => 'ENE-RES-CEEAC-01', 'name' => 'Interconnexions haute tension', 'category' => 'ENE-RES', 'organisation' => 'CEEAC', 'owner' => 'a.kabongo@sig-ceeac.org', 'countries' => ['CM', 'CG', 'CD', 'GA', 'AO', 'CF'], 'status' => 'submitted', 'public' => false, 'geometry' => 'LINESTRING'],
            ['code' => 'MIN-GIS-CEEAC-01', 'name' => 'Gisements strategiques Afrique centrale', 'category' => 'MIN-GIS', 'organisation' => 'CEEAC', 'owner' => 'p.nzambi@sig-ceeac.org', 'countries' => ['AO', 'CD', 'CF', 'CM', 'GA'], 'status' => 'published', 'public' => false, 'geometry' => 'POINT'],
            ['code' => 'MIN-PER-CD-01', 'name' => 'Permis miniers actifs RDC', 'category' => 'MIN-PER', 'organisation' => 'MEDD-RDC', 'owner' => 'j.lukasa@sig-ceeac.org', 'countries' => ['CD'], 'status' => 'draft', 'public' => false, 'geometry' => 'MULTIPOLYGON'],
            ['code' => 'DEM-POP-CEEAC-01', 'name' => 'Densite de population 2024', 'category' => 'DEM-POP', 'organisation' => 'PNUD', 'owner' => 'r.uwamahoro@sig-ceeac.org', 'countries' => array_keys(CeeacDemoData::countries()), 'status' => 'published', 'public' => true, 'geometry' => 'MULTIPOLYGON'],
            ['code' => 'DEM-URB-CEEAC-01', 'name' => 'Agglomerations urbaines CEEAC', 'category' => 'DEM-URB', 'organisation' => 'CEEAC', 'owner' => 'e.nguema@sig-ceeac.org', 'countries' => array_keys(CeeacDemoData::countries()), 'status' => 'published', 'public' => true, 'geometry' => 'POINT'],
            ['code' => 'SAN-INF-CEEAC-01', 'name' => 'Infrastructures sanitaires regionales', 'category' => 'SAN-INF', 'organisation' => 'PNUD', 'owner' => 'r.uwamahoro@sig-ceeac.org', 'countries' => array_keys(CeeacDemoData::countries()), 'status' => 'under_review', 'public' => false, 'geometry' => 'POINT'],
            ['code' => 'AGR-CUL-CEEAC-01', 'name' => 'Zones agricoles et bassins de production', 'category' => 'AGR-CUL', 'organisation' => 'FAO', 'owner' => 'af.nzeka@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'TD', 'BI', 'RW'], 'status' => 'published', 'public' => true, 'geometry' => 'MULTIPOLYGON'],
            ['code' => 'ENV-INO-CEEAC-01', 'name' => 'Zones inondables prioritaires', 'category' => 'ENV-INO', 'organisation' => 'CEEAC', 'owner' => 'i.lubamba@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'TD'], 'status' => 'published', 'public' => true, 'geometry' => 'MULTIPOLYGON'],
            ['code' => 'ENV-RIS-CEEAC-01', 'name' => 'Vulnerabilite secheresse et stress hydrique', 'category' => 'ENV-RIS', 'organisation' => 'FAO', 'owner' => 'i.lubamba@sig-ceeac.org', 'countries' => ['TD', 'CF', 'CM', 'AO'], 'status' => 'validated', 'public' => false, 'geometry' => 'MULTIPOLYGON'],
            ['code' => 'CLI-OBS-CEEAC-01', 'name' => 'Stations hydro-meteo et pluviometrie', 'category' => 'CLI-OBS', 'organisation' => 'CEEAC', 'owner' => 'l.ateba@sig-ceeac.org', 'countries' => array_keys(CeeacDemoData::countries()), 'status' => 'submitted', 'public' => false, 'geometry' => 'POINT'],
            ['code' => 'BIO-HAB-CEEAC-01', 'name' => 'Habitats critiques et corridors ecologiques', 'category' => 'BIO-HAB', 'organisation' => 'ANPN', 'owner' => 'p.assoumou@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'GQ', 'RW'], 'status' => 'published', 'public' => true, 'geometry' => 'MULTIPOLYGON'],
        ];

        foreach ($layers as $index => $layer) {
            $bbox = CeeacDemoData::bboxForCountries($layer['countries']);
            $organisationId = $organisationIds[$layer['organisation']] ?? null;
            $ownerId = $owners[$layer['owner']] ?? array_values($owners)[0] ?? null;
            $sensitivityId = $layer['public'] ? $publicSensitivityId : $restrictedSensitivityId;
            $workspaceName = count($layer['countries']) > 3 ? 'ceeac' : 'ceeac_national';
            $workspaceName = str_starts_with($layer['category'], 'FOR-') || str_starts_with($layer['category'], 'ENV-') ? 'ceeac_enviro' : $workspaceName;

            DB::table('sig_layers')->updateOrInsert(
                ['code' => $layer['code']],
                [
                    'category_id' => $categoryIds[$layer['category']] ?? null,
                    'owner_id' => $ownerId,
                    'organisation_id' => $organisationId,
                    'crs_id' => $crsId,
                    'sensitivity_level_id' => $sensitivityId,
                    'code' => $layer['code'],
                    'name' => $layer['name'],
                    'name_en' => $layer['name'],
                    'abstract' => $this->abstractFor($layer['name'], $layer['countries']),
                    'geometry_type' => $layer['geometry'],
                    'source_type' => 'vector',
                    'status' => $layer['status'],
                    'geoserver_workspace' => in_array($layer['status'], ['published', 'validated'], true) ? $workspaceName : null,
                    'geoserver_store' => in_array($layer['status'], ['published', 'validated'], true) ? $workspaceName . '_postgis' : null,
                    'geoserver_layer' => in_array($layer['status'], ['published', 'validated'], true) ? Str::slug(strtolower($layer['code']), '_') : null,
                    'default_style' => $layer['geometry'] === 'POINT' ? 'point-symbol' : ($layer['geometry'] === 'LINESTRING' ? 'line-stroke' : 'polygon-fill'),
                    'on_geoserver' => $layer['status'] === 'published',
                    'is_public' => $layer['public'],
                    'is_queryable' => true,
                    'is_downloadable' => $layer['public'],
                    'bbox_min_x' => $bbox[0],
                    'bbox_min_y' => $bbox[1],
                    'bbox_max_x' => $bbox[2],
                    'bbox_max_y' => $bbox[3],
                    'data_date' => now()->subMonths(6)->toDateString(),
                    'last_update_date' => now()->subDays(10 + $index)->toDateString(),
                    'feature_count' => $this->featureCountFor($layer['geometry'], $index),
                    'file_size_bytes' => 1500000 + ($index * 180000),
                    'source_url' => 'https://demo.sig-ceeac.org/layers/' . strtolower($layer['code']),
                    'file_path' => 'sig_layers/demo/' . strtolower($layer['code']) . '.zip',
                    'file_original_name' => strtolower($layer['code']) . '.zip',
                    'file_mime_type' => 'application/zip',
                    'attributes_schema' => json_encode($this->attributesFor($layer['geometry'])),
                    'style_config' => json_encode(['theme' => $layer['category']]),
                    'metadata' => json_encode(['countries' => $layer['countries'], 'seed' => 'demo']),
                    'updated_at' => now(),
                    'created_at' => now()->subMonths(4),
                ]
            );

            $layerId = DB::table('sig_layers')->where('code', $layer['code'])->value('id');
            if (! $layerId) {
                continue;
            }

            DB::table('layer_country')->where('sig_layer_id', $layerId)->delete();
            foreach ($layer['countries'] as $countryIso) {
                $countryId = $countryIds[$countryIso] ?? null;
                if ($countryId) {
                    DB::table('layer_country')->insertOrIgnore([
                        'sig_layer_id' => $layerId,
                        'country_id' => $countryId,
                    ]);
                }
            }

            DB::table('ogc_services')->where('sig_layer_id', $layerId)->delete();
            if (in_array($layer['status'], ['published', 'validated'], true)) {
                DB::table('ogc_services')->insert([
                    'sig_layer_id' => $layerId,
                    'workspace_id' => $workspaceIds[$workspaceName] ?? null,
                    'service_type' => 'WMS',
                    'service_url' => rtrim(config('sig.geoserver.public_url', config('sig.geoserver.url')), '/') . '/ows',
                    'layer_name' => Str::slug(strtolower($layer['code']), '_'),
                    'style_name' => $layer['geometry'] === 'POINT' ? 'point-symbol' : 'polygon-fill',
                    'is_active' => $layer['status'] === 'published',
                    'published_at' => $layer['status'] === 'published' ? now()->subMonths(2) : null,
                    'last_sync_at' => now()->subDays(2),
                    'capabilities' => json_encode(['format' => 'image/png', 'queryable' => true]),
                    'created_at' => now()->subMonths(2),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function abstractFor(string $name, array $countries): string
    {
        return "{$name} constitue une couche de demonstration plausible pour " . implode(', ', $countries) . ". Elle est structuree pour alimenter cartes, filtres, rapports, exports et services OGC.";
    }

    private function featureCountFor(string $geometryType, int $index): int
    {
        return match ($geometryType) {
            'POINT' => 120 + ($index * 18),
            'LINESTRING' => 35 + ($index * 12),
            default => 20 + ($index * 8),
        };
    }

    private function attributesFor(string $geometryType): array
    {
        $base = [
            ['name' => 'code', 'type' => 'string'],
            ['name' => 'name', 'type' => 'string'],
            ['name' => 'country_iso', 'type' => 'string'],
            ['name' => 'status', 'type' => 'string'],
        ];

        return match ($geometryType) {
            'POINT' => array_merge($base, [['name' => 'capacity', 'type' => 'integer'], ['name' => 'operator', 'type' => 'string']]),
            'LINESTRING' => array_merge($base, [['name' => 'length_km', 'type' => 'decimal'], ['name' => 'surface', 'type' => 'string']]),
            default => array_merge($base, [['name' => 'area_km2', 'type' => 'decimal'], ['name' => 'class', 'type' => 'string']]),
        };
    }
}

<?php

namespace Database\Seeders;

use Database\Seeders\Support\CeeacDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatasetsSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = DB::table('layer_categories')->pluck('id', 'code');
        $organisationIds = DB::table('organisations')->pluck('id', 'acronym');
        $countryIds = DB::table('countries')->pluck('id', 'iso2');
        $sensitivityIds = DB::table('sensitivity_levels')->pluck('id', 'code');
        $owners = DB::table('users')->pluck('id', 'email');
        $layerIds = DB::table('sig_layers')->pluck('id', 'code');

        $datasets = [
            ['code' => 'DS-ADM-CEEAC-2024', 'title' => 'Limites administratives harmonisees CEEAC', 'format' => 'shapefile', 'status' => 'published', 'access_type' => 'open', 'category' => 'ADM-LIM', 'organisation' => 'CEEAC', 'owner' => 'r.nkeng@sig-ceeac.org', 'countries' => array_keys(CeeacDemoData::countries()), 'layers' => ['ADM-LIM-CEEAC-01', 'ADM-LIM-CEEAC-02']],
            ['code' => 'DS-ADM-CD-2024', 'title' => 'Decoupage administratif RDC niveau 1 et 2', 'format' => 'geojson', 'status' => 'published', 'access_type' => 'open', 'category' => 'ADM-LIM', 'organisation' => 'IGC', 'owner' => 'j.lukasa@sig-ceeac.org', 'countries' => ['CD'], 'layers' => ['ADM-LIM-CEEAC-02']],
            ['code' => 'DS-TRN-CEEAC-2024', 'title' => 'Base regionale corridors et reseaux routiers', 'format' => 'gpkg', 'status' => 'published', 'access_type' => 'restricted', 'category' => 'TRN-ROU', 'organisation' => 'CEEAC', 'owner' => 'jp.mvondo@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'TD', 'AO'], 'layers' => ['TRN-ROU-CEEAC-01', 'TRN-COR-CEEAC-01']],
            ['code' => 'DS-TRN-CM-2024', 'title' => 'Inventaire routier Cameroun', 'format' => 'xlsx', 'status' => 'validated', 'access_type' => 'restricted', 'category' => 'TRN-ROU', 'organisation' => 'MINTP', 'owner' => 'mc.tsafack@sig-ceeac.org', 'countries' => ['CM'], 'layers' => ['TRN-ROU-CEEAC-01']],
            ['code' => 'DS-ENV-CONGO-2024', 'title' => 'Couverture forestiere bassin du Congo', 'format' => 'geotiff', 'status' => 'published', 'access_type' => 'open', 'category' => 'FOR-DEN', 'organisation' => 'COMIFAC', 'owner' => 't.eboumbou@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'GQ'], 'layers' => ['FOR-DEN-CEEAC-01']],
            ['code' => 'DS-ENV-DEFOR-2024', 'title' => 'Suivi de la deforestation 2001-2024', 'format' => 'geojson', 'status' => 'submitted', 'access_type' => 'restricted', 'category' => 'FOR-DEF', 'organisation' => 'COMIFAC', 'owner' => 'i.lubamba@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'GQ'], 'layers' => ['FOR-DEF-CEEAC-01']],
            ['code' => 'DS-EAU-LT-2024', 'title' => 'Serie historique evolution du Lac Tchad', 'format' => 'geojson', 'status' => 'published', 'access_type' => 'open', 'category' => 'EAU-LAC', 'organisation' => 'ABLT-TD', 'owner' => 's.mahamat@sig-ceeac.org', 'countries' => ['TD', 'CM'], 'layers' => ['EAU-LAC-TD-01']],
            ['code' => 'DS-EAU-BAS-2024', 'title' => 'Atlas hydrographique Afrique centrale', 'format' => 'csv', 'status' => 'published', 'access_type' => 'restricted', 'category' => 'EAU-BAS', 'organisation' => 'CEEAC', 'owner' => 'l.ateba@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'TD'], 'layers' => ['EAU-FLV-CEEAC-01', 'EAU-BAS-CEEAC-01']],
            ['code' => 'DS-ENE-CEEAC-2024', 'title' => 'Interconnexions energetiques et centrales hydroelectriques', 'format' => 'gpkg', 'status' => 'validated', 'access_type' => 'restricted', 'category' => 'ENE-HYD', 'organisation' => 'CEEAC', 'owner' => 'a.kabongo@sig-ceeac.org', 'countries' => ['CM', 'CG', 'CD', 'GA', 'AO'], 'layers' => ['ENE-HYD-CEEAC-01', 'ENE-RES-CEEAC-01']],
            ['code' => 'DS-MIN-CD-2024', 'title' => 'Permis miniers actifs RDC', 'format' => 'shapefile', 'status' => 'draft', 'access_type' => 'confidential', 'category' => 'MIN-PER', 'organisation' => 'MEDD-RDC', 'owner' => 'j.lukasa@sig-ceeac.org', 'countries' => ['CD'], 'layers' => ['MIN-PER-CD-01']],
            ['code' => 'DS-DEM-CEEAC-2024', 'title' => 'Population et urbanisation CEEAC', 'format' => 'csv', 'status' => 'published', 'access_type' => 'open', 'category' => 'DEM-POP', 'organisation' => 'PNUD', 'owner' => 'r.uwamahoro@sig-ceeac.org', 'countries' => array_keys(CeeacDemoData::countries()), 'layers' => ['DEM-POP-CEEAC-01', 'DEM-URB-CEEAC-01']],
            ['code' => 'DS-SAN-CEEAC-2024', 'title' => 'Infrastructures sanitaires et desserte territoriale', 'format' => 'csv', 'status' => 'under_review', 'access_type' => 'restricted', 'category' => 'SAN-INF', 'organisation' => 'PNUD', 'owner' => 'r.uwamahoro@sig-ceeac.org', 'countries' => array_keys(CeeacDemoData::countries()), 'layers' => ['SAN-INF-CEEAC-01']],
            ['code' => 'DS-AGR-CEEAC-2024', 'title' => 'Zones agricoles et bassins de production', 'format' => 'geotiff', 'status' => 'published', 'access_type' => 'open', 'category' => 'AGR-CUL', 'organisation' => 'FAO', 'owner' => 'af.nzeka@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'TD', 'BI', 'RW'], 'layers' => ['AGR-CUL-CEEAC-01']],
            ['code' => 'DS-RISK-CEEAC-2024', 'title' => 'Vulnerabilite climatique et zones inondables', 'format' => 'geojson', 'status' => 'published', 'access_type' => 'open', 'category' => 'ENV-INO', 'organisation' => 'CEEAC', 'owner' => 'i.lubamba@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'TD'], 'layers' => ['ENV-INO-CEEAC-01', 'ENV-RIS-CEEAC-01']],
            ['code' => 'DS-BIO-CEEAC-2024', 'title' => 'Habitats critiques et corridors ecologiques', 'format' => 'geojson', 'status' => 'published', 'access_type' => 'open', 'category' => 'BIO-HAB', 'organisation' => 'ANPN', 'owner' => 'p.assoumou@sig-ceeac.org', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'GQ', 'RW'], 'layers' => ['BIO-HAB-CEEAC-01']],
        ];

        foreach ($datasets as $index => $dataset) {
            $bbox = CeeacDemoData::bboxForCountries($dataset['countries']);
            $datasetId = DB::table('datasets')->updateOrInsert(
                ['code' => $dataset['code']],
                [
                    'owner_id' => $owners[$dataset['owner']] ?? null,
                    'organisation_id' => $organisationIds[$dataset['organisation']] ?? null,
                    'category_id' => $categoryIds[$dataset['category']] ?? null,
                    'sensitivity_level_id' => $dataset['access_type'] === 'open'
                        ? ($sensitivityIds['PUBLIC'] ?? null)
                        : ($sensitivityIds['RESTREINT'] ?? $sensitivityIds['CONFIDENTIEL'] ?? null),
                    'code' => $dataset['code'],
                    'title' => $dataset['title'],
                    'description' => $this->descriptionFor($dataset['title']),
                    'format' => $dataset['format'],
                    'status' => $dataset['status'],
                    'access_type' => $dataset['access_type'],
                    'keywords' => json_encode($this->keywordsFor($dataset['title'])),
                    'lineage' => 'Consolidation multi-sources avec controle institutionnel et nettoyage attributaire.',
                    'data_quality' => 'Qualite demo elevee avec schema stable et couverture regionale exploitable.',
                    'file_path' => 'datasets/demo/' . strtolower($dataset['code']) . '.zip',
                    'file_original_name' => strtolower($dataset['code']) . '.zip',
                    'file_mime_type' => 'application/zip',
                    'file_size_bytes' => 2500000 + ($index * 210000),
                    'file_hash' => hash('sha256', $dataset['code']),
                    'data_start_date' => now()->subYears(4)->startOfYear()->toDateString(),
                    'data_end_date' => now()->subMonths(1)->toDateString(),
                    'publication_date' => in_array($dataset['status'], ['published', 'validated'], true) ? now()->subDays(40 + $index)->toDateString() : null,
                    'source_organisation' => $dataset['organisation'],
                    'license' => $dataset['access_type'] === 'open' ? 'CC BY 4.0' : 'Usage institutionnel controle',
                    'language' => 'fr',
                    'spatial_resolution_m' => in_array($dataset['format'], ['geotiff', 'geojson'], true) ? 30 : 1000,
                    'bbox_min_x' => $bbox[0],
                    'bbox_min_y' => $bbox[1],
                    'bbox_max_x' => $bbox[2],
                    'bbox_max_y' => $bbox[3],
                    'version' => 1,
                    'download_count' => in_array($dataset['status'], ['published', 'validated'], true) ? 20 + ($index * 7) : 0,
                    'view_count' => 45 + ($index * 11),
                    'feature_count' => 250 + ($index * 120),
                    'validation_notes' => $dataset['status'] === 'validated' ? 'Pret pour publication apres arbitrage metier.' : null,
                    'metadata_iso' => json_encode(['topicCategory' => 'geoscientificInformation']),
                    'metadata' => json_encode(['countries' => $dataset['countries'], 'seed' => 'demo']),
                    'updated_at' => now(),
                    'created_at' => now()->subMonths(5),
                ]
            );

            $id = DB::table('datasets')->where('code', $dataset['code'])->value('id');
            if (! $id) {
                continue;
            }

            DB::table('dataset_country')->where('dataset_id', $id)->delete();
            foreach ($dataset['countries'] as $countryIso) {
                if (isset($countryIds[$countryIso])) {
                    DB::table('dataset_country')->insertOrIgnore([
                        'dataset_id' => $id,
                        'country_id' => $countryIds[$countryIso],
                    ]);
                }
            }

            DB::table('dataset_layer')->where('dataset_id', $id)->delete();
            foreach ($dataset['layers'] as $layerCode) {
                if (isset($layerIds[$layerCode])) {
                    DB::table('dataset_layer')->insertOrIgnore([
                        'dataset_id' => $id,
                        'sig_layer_id' => $layerIds[$layerCode],
                    ]);
                }
            }
        }
    }

    private function descriptionFor(string $title): string
    {
        return "{$title} est un jeu de donnees de demonstration credible, structure pour alimenter filtres, exports, moteur de recherche, portail open data et tableaux de bord.";
    }

    private function keywordsFor(string $title): array
    {
        return array_slice(array_unique(array_filter(explode(' ', strtolower(str_replace('-', ' ', $title))))), 0, 6);
    }
}

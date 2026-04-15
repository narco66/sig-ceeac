<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeoServerWorkspaceSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $workspaces = [
            [
                'name'          => 'ceeac',
                'namespace_uri' => 'http://sig.ceeac.int/ceeac',
                'description'   => 'Workspace régional principal CEEAC — couches transnationales et régionales',
                'is_default'    => true,
                'is_active'     => true,
                'last_sync_at'  => $now,
            ],
            [
                'name'          => 'ceeac_national',
                'namespace_uri' => 'http://sig.ceeac.int/national',
                'description'   => 'Workspace pour les couches nationales des 11 États membres',
                'is_default'    => false,
                'is_active'     => true,
                'last_sync_at'  => $now,
            ],
            [
                'name'          => 'ceeac_enviro',
                'namespace_uri' => 'http://sig.ceeac.int/environment',
                'description'   => 'Workspace dédié aux données environnementales et forestières (COMIFAC)',
                'is_default'    => false,
                'is_active'     => true,
                'last_sync_at'  => $now,
            ],
        ];

        foreach ($workspaces as $ws) {
            DB::table('geoserver_workspaces')->updateOrInsert(
                ['name' => $ws['name']],
                array_merge($ws, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // Stores PostGIS pour chaque workspace
        $wsIds = DB::table('geoserver_workspaces')->pluck('id', 'name');

        $stores = [
            [
                'workspace_id'  => $wsIds['ceeac'] ?? 1,
                'name'          => 'ceeac_postgis',
                'type'          => 'PostGIS',
                'description'   => 'Datastore PostGIS principal — base sig_ceeac',
                'host'          => env('DB_HOST', 'localhost'),
                'port'          => env('DB_PORT', '5432'),
                'database_name' => env('DB_DATABASE', 'sig_ceeac'),
                'schema'        => 'public',
                'is_default'    => true,
                'is_active'     => true,
            ],
            [
                'workspace_id'  => $wsIds['ceeac_national'] ?? 2,
                'name'          => 'ceeac_national_postgis',
                'type'          => 'PostGIS',
                'description'   => 'Datastore PostGIS pour les couches nationales',
                'host'          => env('DB_HOST', 'localhost'),
                'port'          => env('DB_PORT', '5432'),
                'database_name' => env('DB_DATABASE', 'sig_ceeac'),
                'schema'        => 'public',
                'is_default'    => false,
                'is_active'     => true,
            ],
            [
                'workspace_id'  => $wsIds['ceeac_enviro'] ?? 3,
                'name'          => 'ceeac_enviro_postgis',
                'type'          => 'PostGIS',
                'description'   => 'Datastore PostGIS pour les données environnementales',
                'host'          => env('DB_HOST', 'localhost'),
                'port'          => env('DB_PORT', '5432'),
                'database_name' => env('DB_DATABASE', 'sig_ceeac'),
                'schema'        => 'public',
                'is_default'    => false,
                'is_active'     => true,
            ],
        ];

        foreach ($stores as $store) {
            DB::table('geoserver_stores')->updateOrInsert(
                ['workspace_id' => $store['workspace_id'], 'name' => $store['name']],
                array_merge($store, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        $this->command->info('GeoServer : 3 workspaces + 3 stores créés.');
    }
}

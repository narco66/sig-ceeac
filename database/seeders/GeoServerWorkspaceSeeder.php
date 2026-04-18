<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeoServerWorkspaceSeeder extends Seeder
{
    public function run(): void
    {
        $workspaces = [
            ['name' => 'ceeac', 'namespace_uri' => 'https://sig.ceeac.org/geoserver/ceeac', 'description' => 'Workspace regional principal', 'is_default' => true],
            ['name' => 'ceeac_national', 'namespace_uri' => 'https://sig.ceeac.org/geoserver/ceeac_national', 'description' => 'Workspace des couches nationales', 'is_default' => false],
            ['name' => 'ceeac_enviro', 'namespace_uri' => 'https://sig.ceeac.org/geoserver/ceeac_enviro', 'description' => 'Workspace environnement et forets', 'is_default' => false],
        ];

        foreach ($workspaces as $workspace) {
            DB::table('geoserver_workspaces')->updateOrInsert(
                ['name' => $workspace['name']],
                $workspace + ['is_active' => true, 'last_sync_at' => now(), 'updated_at' => now(), 'created_at' => now()]
            );
        }

        $workspaceIds = DB::table('geoserver_workspaces')->pluck('id', 'name');

        foreach (['ceeac', 'ceeac_national', 'ceeac_enviro'] as $name) {
            DB::table('geoserver_stores')->updateOrInsert(
                ['workspace_id' => $workspaceIds[$name], 'name' => $name . '_postgis'],
                [
                    'workspace_id' => $workspaceIds[$name],
                    'name' => $name . '_postgis',
                    'type' => 'PostGIS',
                    'connection_string' => sprintf(
                        'host=%s;port=%s;db=%s;schema=public',
                        env('DB_HOST', '127.0.0.1'),
                        env('DB_PORT', '5432'),
                        env('DB_DATABASE', 'sig_ceeac')
                    ),
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}

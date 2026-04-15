<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Ajoute les index de performance manquants :
 * - Index B-tree sur created_at / updated_at pour les tris chronologiques fréquents
 *
 * Note : les index GiST PostGIS sur countries.boundary et administrative_units.boundary
 * sont déjà créés par leurs migrations respectives (spatialIndex). La table sig_layers
 * ne possède pas de colonne géométrique (geometry_type est un enum de métadonnée).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Index B-tree sur timestamps (tri et filtre chronologique)
        foreach (['sig_layers', 'datasets', 'documents', 'projects'] as $table) {
            DB::statement("CREATE INDEX IF NOT EXISTS {$table}_created_at_idx ON {$table} (created_at DESC)");
            DB::statement("CREATE INDEX IF NOT EXISTS {$table}_updated_at_idx ON {$table} (updated_at DESC)");
        }
    }

    public function down(): void
    {
        foreach (['sig_layers', 'datasets', 'documents', 'projects'] as $table) {
            DB::statement("DROP INDEX IF EXISTS {$table}_created_at_idx");
            DB::statement("DROP INDEX IF EXISTS {$table}_updated_at_idx");
        }
    }
};

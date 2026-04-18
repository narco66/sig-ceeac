<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Laravel uses a CHECK constraint for enum on PostgreSQL.
    // We drop the old constraint and recreate it with the added 'csv' value.

    public function up(): void
    {
        DB::statement(<<<'SQL'
            ALTER TABLE sig_layers
                DROP CONSTRAINT IF EXISTS sig_layers_source_type_check;
        SQL);

        DB::statement(<<<'SQL'
            ALTER TABLE sig_layers
                ADD CONSTRAINT sig_layers_source_type_check
                CHECK (source_type IN (
                    'vector','raster','wms','wfs','wmts','xyz','csv','geojson','other'
                ));
        SQL);
    }

    public function down(): void
    {
        DB::statement(<<<'SQL'
            ALTER TABLE sig_layers
                DROP CONSTRAINT IF EXISTS sig_layers_source_type_check;
        SQL);

        DB::statement(<<<'SQL'
            ALTER TABLE sig_layers
                ADD CONSTRAINT sig_layers_source_type_check
                CHECK (source_type IN (
                    'vector','raster','wms','wfs','wmts','xyz','geojson','other'
                ));
        SQL);
    }
};

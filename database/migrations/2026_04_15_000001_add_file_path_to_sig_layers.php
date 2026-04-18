<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sig_layers', function (Blueprint $table) {
            $table->string('file_path', 500)->nullable()->after('source_url')
                  ->comment('Chemin du fichier géospatial stocké (shapefile zip, GeoJSON, GPKG…)');
            $table->string('file_original_name', 255)->nullable()->after('file_path')
                  ->comment('Nom original du fichier uploadé');
            $table->string('file_mime_type', 100)->nullable()->after('file_original_name');
            $table->boolean('on_geoserver')->default(false)->after('default_style')
                  ->comment('Vrai si la couche est publiée sur GeoServer');
        });
    }

    public function down(): void
    {
        Schema::table('sig_layers', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'file_original_name', 'file_mime_type', 'on_geoserver']);
        });
    }
};

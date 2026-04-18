<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_jobs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('Utilisateur qui a lancé l\'import');
            $table->unsignedBigInteger('sig_layer_id')->nullable()->comment('Couche SIG cible (optionnel)');
            $table->string('name', 255)->comment('Nom descriptif du job');
            $table->string('source_format', 30)->comment('geojson, csv, shapefile, gpkg, kml');
            $table->string('source_file_path', 500)->nullable()->comment('Fichier uploadé sur disque local');
            $table->string('source_file_name', 255)->nullable();
            $table->unsignedBigInteger('source_file_size')->nullable();
            $table->string('target_table', 100)->nullable()->comment('Table PostGIS cible (si sans couche liée)');
            $table->string('geometry_column', 50)->default('geom')->comment('Nom de la colonne géométrie PostGIS');
            $table->string('geometry_type', 50)->nullable()->comment('Type de géométrie attendu');
            $table->integer('srid')->default(4326)->comment('EPSG de la source');
            // Options CSV
            $table->string('csv_delimiter', 5)->default(',');
            $table->string('csv_lon_column', 100)->nullable();
            $table->string('csv_lat_column', 100)->nullable();
            $table->string('csv_encoding', 30)->default('UTF-8');
            // Statut & progression
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'cancelled'])
                  ->default('pending');
            $table->unsignedInteger('total_features')->default(0);
            $table->unsignedInteger('imported_features')->default(0);
            $table->unsignedInteger('failed_features')->default(0);
            $table->unsignedInteger('skipped_features')->default(0);
            $table->tinyInteger('progress_pct')->default(0);
            // Résultat
            $table->jsonb('column_mapping')->nullable()->comment('Mapping attributs source → cible');
            $table->jsonb('errors')->nullable()->comment('Liste des erreurs par ligne (max 100)');
            $table->text('error_message')->nullable()->comment('Erreur globale si status=failed');
            $table->text('validation_report')->nullable();
            // Timestamps
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('sig_layer_id')->references('id')->on('sig_layers')->nullOnDelete();

            $table->index(['status', 'user_id']);
            $table->index('sig_layer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_jobs');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('datasets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id');
            $table->unsignedBigInteger('organisation_id')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('sensitivity_level_id')->nullable();
            $table->string('code', 60)->unique();
            $table->string('title', 250);
            $table->text('description')->nullable();
            $table->enum('format', [
                'shapefile', 'geojson', 'gpkg', 'kml', 'kmz',
                'csv', 'xlsx', 'geotiff', 'netcdf', 'wms', 'wfs', 'api', 'other',
            ])->default('shapefile');
            $table->enum('status', [
                'draft', 'submitted', 'under_review', 'validated',
                'rejected', 'published', 'archived',
            ])->default('draft');
            $table->enum('access_type', ['open', 'restricted', 'confidential'])->default('restricted');
            $table->string('file_path')->nullable();
            $table->unsignedBigInteger('file_size_bytes')->nullable();
            $table->string('file_hash', 64)->nullable()->comment('SHA-256 checksum');
            $table->date('data_start_date')->nullable();
            $table->date('data_end_date')->nullable();
            $table->date('publication_date')->nullable();
            $table->string('source_organisation', 200)->nullable();
            $table->string('license', 100)->nullable();
            $table->string('language', 10)->default('fr');
            $table->decimal('spatial_resolution_m', 10, 4)->nullable();
            $table->decimal('bbox_min_x', 10, 7)->nullable();
            $table->decimal('bbox_min_y', 10, 7)->nullable();
            $table->decimal('bbox_max_x', 10, 7)->nullable();
            $table->decimal('bbox_max_y', 10, 7)->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->unsignedBigInteger('parent_version_id')->nullable()->comment('Version précédente');
            $table->integer('download_count')->default(0);
            $table->integer('view_count')->default(0);
            $table->text('validation_notes')->nullable();
            $table->unsignedBigInteger('validated_by')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->jsonb('metadata_iso')->nullable()->comment('Métadonnées ISO 19115');
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('owner_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('organisation_id')->references('id')->on('organisations')->nullOnDelete();
            $table->foreign('category_id')->references('id')->on('layer_categories')->nullOnDelete();
            $table->foreign('sensitivity_level_id')->references('id')->on('sensitivity_levels')->nullOnDelete();
            $table->foreign('parent_version_id')->references('id')->on('datasets')->nullOnDelete();
            $table->foreign('validated_by')->references('id')->on('users')->nullOnDelete();

            $table->index(['status', 'access_type']);
            $table->index('owner_id');
            $table->index('format');
        });

        // Pivot: datasets ↔ countries
        Schema::create('dataset_country', function (Blueprint $table) {
            $table->unsignedBigInteger('dataset_id');
            $table->unsignedBigInteger('country_id');
            $table->primary(['dataset_id', 'country_id']);
            $table->foreign('dataset_id')->references('id')->on('datasets')->cascadeOnDelete();
            $table->foreign('country_id')->references('id')->on('countries')->cascadeOnDelete();
        });

        // Pivot: datasets ↔ layers
        Schema::create('dataset_layer', function (Blueprint $table) {
            $table->unsignedBigInteger('dataset_id');
            $table->unsignedBigInteger('sig_layer_id');
            $table->primary(['dataset_id', 'sig_layer_id']);
            $table->foreign('dataset_id')->references('id')->on('datasets')->cascadeOnDelete();
            $table->foreign('sig_layer_id')->references('id')->on('sig_layers')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataset_layer');
        Schema::dropIfExists('dataset_country');
        Schema::dropIfExists('datasets');
    }
};

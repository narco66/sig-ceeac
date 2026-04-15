<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sig_layers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('owner_id')->comment('User ID du responsable');
            $table->unsignedBigInteger('organisation_id')->nullable();
            $table->unsignedBigInteger('crs_id')->nullable()->comment('Coordinate Reference System');
            $table->unsignedBigInteger('sensitivity_level_id')->nullable();
            $table->string('code', 60)->unique()->comment('Identifiant technique unique');
            $table->string('name', 200);
            $table->string('name_en', 200)->nullable();
            $table->text('abstract')->nullable();
            $table->enum('geometry_type', [
                'POINT', 'MULTIPOINT',
                'LINESTRING', 'MULTILINESTRING',
                'POLYGON', 'MULTIPOLYGON',
                'GEOMETRYCOLLECTION',
                'RASTER', 'NONE',
            ])->default('POLYGON');
            $table->enum('source_type', [
                'vector', 'raster', 'wms', 'wfs', 'wmts', 'xyz', 'geojson', 'other'
            ])->default('vector');
            $table->enum('status', [
                'draft', 'submitted', 'under_review', 'validated',
                'rejected', 'published', 'archived',
            ])->default('draft');
            $table->string('geoserver_workspace', 80)->nullable();
            $table->string('geoserver_store', 80)->nullable();
            $table->string('geoserver_layer', 150)->nullable();
            $table->string('default_style', 150)->nullable();
            $table->boolean('is_public')->default(false);
            $table->boolean('is_queryable')->default(true);
            $table->boolean('is_downloadable')->default(false);
            $table->decimal('min_scale', 15, 2)->nullable();
            $table->decimal('max_scale', 15, 2)->nullable();
            $table->decimal('bbox_min_x', 10, 7)->nullable();
            $table->decimal('bbox_min_y', 10, 7)->nullable();
            $table->decimal('bbox_max_x', 10, 7)->nullable();
            $table->decimal('bbox_max_y', 10, 7)->nullable();
            $table->date('data_date')->nullable()->comment('Date des données');
            $table->date('last_update_date')->nullable();
            $table->unsignedBigInteger('feature_count')->nullable();
            $table->unsignedBigInteger('file_size_bytes')->nullable();
            $table->string('source_url', 500)->nullable();
            $table->jsonb('attributes_schema')->nullable()->comment('Schéma JSON des attributs');
            $table->jsonb('style_config')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->text('validation_notes')->nullable();
            $table->unsignedBigInteger('validated_by')->nullable();
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('category_id')->references('id')->on('layer_categories')->nullOnDelete();
            $table->foreign('owner_id')->references('id')->on('users')->restrictOnDelete();
            $table->foreign('organisation_id')->references('id')->on('organisations')->nullOnDelete();
            $table->foreign('crs_id')->references('id')->on('coordinate_reference_systems')->nullOnDelete();
            $table->foreign('sensitivity_level_id')->references('id')->on('sensitivity_levels')->nullOnDelete();
            $table->foreign('validated_by')->references('id')->on('users')->nullOnDelete();

            $table->index(['status', 'is_public']);
            $table->index(['category_id', 'status']);
            $table->index('owner_id');
            $table->index('geoserver_layer');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sig_layers');
    }
};

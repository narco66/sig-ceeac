<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── GeoServer workspaces ────────────────────────────
        Schema::create('geoserver_workspaces', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
            $table->string('namespace_uri', 200)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_sync_at')->nullable();
            $table->timestamps();
        });

        // ── GeoServer stores ─────────────────────────────────
        Schema::create('geoserver_stores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workspace_id');
            $table->string('name', 100);
            $table->enum('type', ['PostGIS', 'Shapefile', 'GeoTIFF', 'WMS', 'WFS', 'other'])->default('PostGIS');
            $table->string('connection_string', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['workspace_id', 'name']);
            $table->foreign('workspace_id')->references('id')->on('geoserver_workspaces')->cascadeOnDelete();
        });

        // ── OGC Service publications ─────────────────────────
        Schema::create('ogc_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sig_layer_id');
            $table->unsignedBigInteger('workspace_id')->nullable();
            $table->enum('service_type', ['WMS', 'WFS', 'WMTS', 'WCS', 'WPS'])->default('WMS');
            $table->string('service_url', 500)->nullable();
            $table->string('layer_name', 200);
            $table->string('style_name', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamp('last_sync_at')->nullable();
            $table->jsonb('capabilities')->nullable()->comment('Capacités du service JSON');
            $table->timestamps();

            $table->foreign('sig_layer_id')->references('id')->on('sig_layers')->cascadeOnDelete();
            $table->foreign('workspace_id')->references('id')->on('geoserver_workspaces')->nullOnDelete();
            $table->index(['sig_layer_id', 'service_type']);
        });

        // ── Map views (saved map configurations) ────────────
        Schema::create('map_views', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('created_by');
            $table->string('name', 200);
            $table->text('description')->nullable();
            $table->decimal('center_lat', 10, 7)->nullable();
            $table->decimal('center_lng', 10, 7)->nullable();
            $table->unsignedSmallInteger('zoom_level')->default(5);
            $table->jsonb('layer_config')->nullable()->comment('Config JSON des couches actives');
            $table->jsonb('basemap_config')->nullable();
            $table->boolean('is_public')->default(false);
            $table->boolean('is_default')->default(false);
            $table->integer('view_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('created_by')->references('id')->on('users')->restrictOnDelete();
            $table->index('created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('map_views');
        Schema::dropIfExists('ogc_services');
        Schema::dropIfExists('geoserver_stores');
        Schema::dropIfExists('geoserver_workspaces');
    }
};

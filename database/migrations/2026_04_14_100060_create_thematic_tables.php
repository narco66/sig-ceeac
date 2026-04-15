<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Thematic domains ────────────────────────────────
        Schema::create('thematic_domains', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->string('name_en', 150)->nullable();
            $table->text('description')->nullable();
            $table->string('color_hex', 7)->nullable()->comment('Couleur hexadécimale pour UI');
            $table->string('icon', 80)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('parent_id')->references('id')->on('thematic_domains')->nullOnDelete();
            $table->index(['parent_id', 'sort_order']);
        });

        // ── Coordinate Reference Systems ─────────────────────
        Schema::create('coordinate_reference_systems', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('srid')->unique()->comment('EPSG SRID');
            $table->string('code', 20)->comment('Ex: EPSG:4326');
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->enum('type', ['geographic', 'projected', 'vertical', 'compound'])->default('geographic');
            $table->string('datum', 80)->nullable();
            $table->string('unit', 40)->nullable();
            $table->string('area_of_use', 200)->nullable();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ── Spatial resolutions ──────────────────────────────
        Schema::create('spatial_resolutions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 100);
            $table->decimal('scale_denominator', 15, 2)->nullable()->comment('Dénominateur d\'échelle');
            $table->decimal('pixel_size_m', 10, 4)->nullable()->comment('Taille pixel en mètres');
            $table->enum('category', ['global', 'continental', 'national', 'regional', 'local', 'cadastral']);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // ── Data sensitivity levels ──────────────────────────
        Schema::create('sensitivity_levels', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 80);
            $table->text('description')->nullable();
            $table->string('color_hex', 7)->nullable();
            $table->unsignedTinyInteger('access_level')->default(1)->comment('1=Public, 5=Très restreint');
            $table->boolean('requires_approval')->default(false);
            $table->timestamps();
        });

        // ── Layer categories ─────────────────────────────────
        Schema::create('layer_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('domain_id')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->string('name_en', 150)->nullable();
            $table->text('description')->nullable();
            $table->string('icon', 80)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('domain_id')->references('id')->on('thematic_domains')->nullOnDelete();
            $table->foreign('parent_id')->references('id')->on('layer_categories')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layer_categories');
        Schema::dropIfExists('sensitivity_levels');
        Schema::dropIfExists('spatial_resolutions');
        Schema::dropIfExists('coordinate_reference_systems');
        Schema::dropIfExists('thematic_domains');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('administrative_units', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('country_id');
            $table->unsignedBigInteger('level_id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name', 150);
            $table->string('name_local', 150)->nullable();
            $table->string('code', 30)->nullable();
            $table->string('pcode', 50)->nullable()->comment('Code OCHA P-code');
            $table->decimal('centroid_lat', 10, 7)->nullable();
            $table->decimal('centroid_lng', 10, 7)->nullable();
            $table->unsignedBigInteger('area_km2')->nullable();
            $table->unsignedBigInteger('population')->nullable();
            $table->integer('population_year')->nullable();
            $table->boolean('is_active')->default(true);
            $table->jsonb('metadata')->nullable();
            $table->geometry('boundary', subtype: 'multipolygon', srid: 4326)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('country_id')->references('id')->on('countries')->cascadeOnDelete();
            $table->foreign('level_id')->references('id')->on('administrative_levels')->restrictOnDelete();
            $table->foreign('parent_id')->references('id')->on('administrative_units')->nullOnDelete();

            $table->index(['country_id', 'level_id']);
            $table->index('parent_id');
            $table->index('pcode');
            $table->index('is_active');
            $table->spatialIndex('boundary', 'admin_units_boundary_gist');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('administrative_units');
    }
};

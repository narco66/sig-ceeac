<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('name_en', 150)->nullable();
            $table->string('name_pt', 150)->nullable();
            $table->char('iso2', 2)->unique();
            $table->char('iso3', 3)->unique();
            $table->string('phone_code', 10)->nullable();
            $table->string('capital', 100)->nullable();
            $table->string('currency_code', 3)->nullable();
            $table->string('currency_name', 80)->nullable();
            $table->string('official_language', 50)->nullable();
            $table->unsignedBigInteger('area_km2')->nullable()->comment('Superficie en km²');
            $table->unsignedBigInteger('population')->nullable()->comment('Population estimée');
            $table->boolean('is_member')->default(true)->comment('Membre CEEAC');
            $table->boolean('is_active')->default(true);
            $table->string('flag_path')->nullable();
            $table->decimal('centroid_lat', 10, 7)->nullable();
            $table->decimal('centroid_lng', 10, 7)->nullable();
            $table->jsonb('metadata')->nullable();
            $table->geometry('boundary', subtype: 'multipolygon', srid: 4326)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('is_member');
            $table->index('is_active');
            $table->spatialIndex('boundary', 'countries_boundary_gist');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};

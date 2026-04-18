<?php

namespace Database\Factories;

use App\Models\CoordinateReferenceSystem;
use App\Models\LayerCategory;
use App\Models\Organisation;
use App\Models\SensitivityLevel;
use App\Models\SigLayer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SigLayer>
 */
class SigLayerFactory extends Factory
{
    protected $model = SigLayer::class;

    public function definition(): array
    {
        $geometryType = fake()->randomElement(['POINT', 'LINESTRING', 'POLYGON', 'MULTIPOLYGON']);
        $published = fake()->boolean(35);

        return [
            'category_id'    => LayerCategory::query()->value('id'),
            'owner_id'      => User::factory(),
            'organisation_id' => Organisation::query()->value('id'),
            'crs_id'          => CoordinateReferenceSystem::query()->where('code', 'EPSG:4326')->value('id'),
            'sensitivity_level_id' => SensitivityLevel::query()->orderBy('access_level')->value('id'),
            'code'          => 'LYR-' . strtoupper(Str::random(6)),
            'name'          => fake()->sentence(3),
            'name_en'       => fake()->sentence(3),
            'abstract'      => fake()->paragraph(),
            'geometry_type' => $geometryType,
            'source_type'   => 'vector',
            'status'        => $published ? 'published' : 'draft',
            'geoserver_workspace' => $published ? 'ceeac' : null,
            'geoserver_store'     => $published ? 'ceeac_postgis' : null,
            'geoserver_layer'     => $published ? Str::slug(Str::lower(fake()->unique()->words(3, true)), '_') : null,
            'default_style'       => $geometryType === 'POINT' ? 'point-symbol' : 'polygon-fill',
            'on_geoserver'        => $published,
            'is_public'     => $published,
            'is_queryable'  => true,
            'is_downloadable' => $published,
            'bbox_min_x'    => 8.0,
            'bbox_min_y'    => -4.0,
            'bbox_max_x'    => 10.0,
            'bbox_max_y'    => -2.0,
            'data_date'     => now()->subMonths(6)->toDateString(),
            'last_update_date' => now()->subMonth()->toDateString(),
            'feature_count' => fake()->numberBetween(10, 5000),
            'file_size_bytes' => fake()->numberBetween(100000, 50000000),
            'metadata'      => ['theme' => fake()->word()],
        ];
    }

    public function published(): static
    {
        return $this->state(['status' => 'published', 'is_public' => true]);
    }

    public function draft(): static
    {
        return $this->state(['status' => 'draft']);
    }

    public function withGeoServer(): static
    {
        return $this->state([
            'geoserver_workspace' => 'ceeac',
            'geoserver_store'     => 'ceeac_postgis',
            'geoserver_layer'     => 'lyr_' . strtolower(Str::random(8)),
            'on_geoserver'        => true,
        ]);
    }
}

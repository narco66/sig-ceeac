<?php

namespace Database\Factories;

use App\Models\LayerCategory;
use App\Models\Organisation;
use App\Models\SensitivityLevel;
use App\Models\Dataset;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Dataset>
 */
class DatasetFactory extends Factory
{
    protected $model = Dataset::class;

    public function definition(): array
    {
        $published = fake()->boolean(40);

        return [
            'owner_id'    => User::factory(),
            'organisation_id' => Organisation::query()->value('id'),
            'category_id' => LayerCategory::query()->value('id'),
            'sensitivity_level_id' => SensitivityLevel::query()->orderBy('access_level')->value('id'),
            'code'        => 'DS-' . strtoupper(Str::random(6)),
            'title'       => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'format'      => fake()->randomElement(['geojson', 'shapefile', 'csv', 'gpkg', 'xlsx', 'geotiff']),
            'status'      => $published ? 'published' : 'draft',
            'access_type' => $published ? 'open' : 'restricted',
            'keywords'    => ['ceeac', fake()->word(), fake()->word()],
            'lineage'     => fake()->sentence(),
            'data_quality'=> fake()->sentence(),
            'language'    => 'fr',
            'file_path'   => 'datasets/files/' . Str::uuid() . '.zip',
            'file_original_name' => Str::slug(fake()->words(2, true)) . '.zip',
            'file_mime_type' => 'application/zip',
            'file_size_bytes' => fake()->numberBetween(250000, 90000000),
            'file_hash'   => hash('sha256', (string) Str::uuid()),
            'data_start_date' => now()->subYears(2)->toDateString(),
            'data_end_date'   => now()->subMonths(2)->toDateString(),
            'publication_date' => $published ? now()->subMonth()->toDateString() : null,
            'source_organisation' => fake()->company(),
            'license'     => 'CC BY 4.0',
            'spatial_resolution_m' => fake()->randomElement([10, 30, 100, 250, 1000]),
            'bbox_min_x'  => 8.0,
            'bbox_min_y'  => -4.0,
            'bbox_max_x'  => 10.0,
            'bbox_max_y'  => -2.0,
            'version'     => 1,
            'download_count' => fake()->numberBetween(0, 350),
            'view_count'  => fake()->numberBetween(0, 900),
            'feature_count' => fake()->numberBetween(10, 50000),
            'metadata_iso' => ['topicCategory' => 'environment'],
            'metadata'    => ['source' => 'demo'],
        ];
    }

    public function published(): static
    {
        return $this->state(['status' => 'published', 'access_type' => 'open']);
    }

    public function submitted(): static
    {
        return $this->state(['status' => 'submitted']);
    }
}

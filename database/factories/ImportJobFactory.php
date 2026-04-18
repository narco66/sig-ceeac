<?php

namespace Database\Factories;

use App\Enums\ImportStatus;
use App\Models\ImportJob;
use App\Models\SigLayer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ImportJob>
 */
class ImportJobFactory extends Factory
{
    protected $model = ImportJob::class;

    public function definition(): array
    {
        $status = fake()->randomElement(ImportStatus::cases());
        $startedAt = now()->subDays(fake()->numberBetween(1, 30));

        return [
            'user_id' => User::factory(),
            'sig_layer_id' => SigLayer::query()->value('id') ?? SigLayer::factory(),
            'name' => 'Import ' . fake()->words(3, true),
            'source_format' => fake()->randomElement(['geojson', 'csv', 'shapefile', 'gpkg', 'kml']),
            'source_file_path' => 'import_files/' . Str::uuid() . '.zip',
            'source_file_name' => Str::slug(fake()->words(2, true)) . '.zip',
            'source_file_size' => fake()->numberBetween(100000, 90000000),
            'target_table' => 'import_' . fake()->lexify('????'),
            'geometry_column' => 'geom',
            'geometry_type' => fake()->randomElement(['POINT', 'LINESTRING', 'POLYGON']),
            'srid' => 4326,
            'csv_delimiter' => ',',
            'csv_lon_column' => 'longitude',
            'csv_lat_column' => 'latitude',
            'csv_encoding' => 'UTF-8',
            'status' => $status,
            'total_features' => 1500,
            'imported_features' => $status === ImportStatus::Completed ? 1475 : fake()->numberBetween(0, 1200),
            'failed_features' => $status === ImportStatus::Failed ? 25 : fake()->numberBetween(0, 20),
            'skipped_features' => fake()->numberBetween(0, 30),
            'progress_pct' => $status === ImportStatus::Completed ? 100 : ($status === ImportStatus::Pending ? 0 : fake()->numberBetween(5, 95)),
            'column_mapping' => ['name' => 'nom', 'geom' => 'geometry'],
            'errors' => $status === ImportStatus::Failed ? [['row' => 12, 'message' => 'Geom invalide']] : null,
            'error_message' => $status === ImportStatus::Failed ? 'Le fichier source contient plusieurs geometries invalides.' : null,
            'validation_report' => 'Controle schema et attributs conforme.',
            'started_at' => $status === ImportStatus::Pending ? null : $startedAt,
            'completed_at' => $status->isTerminal() ? $startedAt->copy()->addMinutes(fake()->numberBetween(5, 90)) : null,
        ];
    }

    public function completed(): static
    {
        return $this->state(['status' => ImportStatus::Completed, 'progress_pct' => 100]);
    }
}

<?php

namespace Database\Factories;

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
        return [
            'owner_id'    => User::factory(),
            'code'        => 'DS-' . strtoupper(Str::random(6)),
            'title'       => fake()->words(4, true),
            'description' => fake()->sentence(),
            'format'      => fake()->randomElement(['geojson', 'shapefile', 'csv', 'gpkg']),
            'access_type' => 'open',
            'language'    => 'fr',
            'status'      => 'draft',
            'version'     => '1.0',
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

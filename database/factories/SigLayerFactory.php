<?php

namespace Database\Factories;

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
        return [
            'owner_id'      => User::factory(),
            'code'          => 'LYR-' . strtoupper(Str::random(6)),
            'name'          => fake()->words(3, true),
            'abstract'      => fake()->sentence(),
            'geometry_type' => fake()->randomElement(['POLYGON', 'POINT', 'LINESTRING', 'MULTIPOLYGON']),
            'source_type'   => 'vector',
            'status'        => 'draft',
            'is_public'     => false,
            'is_queryable'  => true,
            'is_downloadable' => false,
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
            'geoserver_workspace' => 'sig_ceeac',
            'geoserver_layer'     => 'LYR-' . strtoupper(Str::random(4)),
        ]);
    }
}

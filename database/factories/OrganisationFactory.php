<?php

namespace Database\Factories;

use App\Models\Organisation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Organisation>
 */
class OrganisationFactory extends Factory
{
    protected $model = Organisation::class;

    public function definition(): array
    {
        return [
            'name'        => fake()->company(),
            'acronym'     => strtoupper(fake()->lexify('???')),
            'type'        => fake()->randomElement(['international', 'ngo', 'ministry', 'agency', 'research', 'commission', 'private', 'other']),
            'description' => fake()->sentence(),
            'is_active'   => true,
        ];
    }

    public function international(): static
    {
        return $this->state(['type' => 'international']);
    }
}

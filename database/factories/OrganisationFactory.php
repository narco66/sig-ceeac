<?php

namespace Database\Factories;

use App\Models\Country;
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
            'country_id'   => Country::factory(),
            'name'        => fake()->company(),
            'acronym'     => strtoupper(fake()->lexify('???')),
            'type'        => fake()->randomElement(['commission', 'ministry', 'agency', 'research', 'ngo', 'international', 'private', 'other']),
            'description' => fake()->paragraph(),
            'website'     => fake()->optional()->url(),
            'email'       => fake()->optional()->companyEmail(),
            'phone'       => fake()->optional()->phoneNumber(),
            'address'     => fake()->optional()->streetAddress(),
            'city'        => fake()->optional()->city(),
            'metadata'    => ['sector' => fake()->randomElement(['sig', 'eau', 'transport', 'environnement'])],
            'is_active'   => true,
        ];
    }

    public function international(): static
    {
        return $this->state(['type' => 'international']);
    }

    public function ministry(): static
    {
        return $this->state(['type' => 'ministry']);
    }
}

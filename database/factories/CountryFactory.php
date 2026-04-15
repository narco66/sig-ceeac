<?php

namespace Database\Factories;

use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Country>
 */
class CountryFactory extends Factory
{
    protected $model = Country::class;

    public function definition(): array
    {
        static $iso2Counter = 0;
        $iso2 = strtoupper(fake()->unique()->lexify('??'));

        return [
            'name'              => fake()->country(),
            'name_en'           => fake()->country(),
            'iso2'              => $iso2,
            'iso3'              => $iso2 . fake()->lexify('?'),
            'capital'           => fake()->city(),
            'currency_code'     => fake()->currencyCode(),
            'official_language' => 'fr',
            'is_member'         => true,
            'is_active'         => true,
            'centroid_lat'      => fake()->latitude(-12, 12),
            'centroid_lng'      => fake()->longitude(8, 36),
        ];
    }

    public function member(): static
    {
        return $this->state(['is_member' => true, 'is_active' => true]);
    }
}

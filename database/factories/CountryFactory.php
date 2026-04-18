<?php

namespace Database\Factories;

use App\Models\Country;
use Database\Seeders\Support\CeeacDemoData;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Country>
 */
class CountryFactory extends Factory
{
    protected $model = Country::class;

    public function definition(): array
    {
        $country = fake()->randomElement(array_values(CeeacDemoData::countries()));

        return [
            'name'              => $country['name'],
            'name_en'           => $country['name_en'],
            'name_pt'           => $country['name_pt'],
            'iso2'              => fake()->unique()->regexify('[A-Z]{2}'),
            'iso3'              => fake()->unique()->regexify('[A-Z]{3}'),
            'phone_code'        => fake()->numerify('+2##'),
            'capital'           => $country['capital'],
            'currency_code'     => $country['currency_code'],
            'currency_name'     => $country['currency_name'],
            'official_language' => $country['official_language'],
            'area_km2'          => $country['area_km2'],
            'population'        => $country['population'],
            'is_member'         => true,
            'is_active'         => true,
            'metadata'          => ['bbox' => $country['bbox']],
            'centroid_lat'      => $country['centroid_lat'],
            'centroid_lng'      => $country['centroid_lng'],
        ];
    }

    public function member(): static
    {
        return $this->state(['is_member' => true, 'is_active' => true]);
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}

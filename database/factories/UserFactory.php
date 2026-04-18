<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\Organisation;
use App\Models\User;
use Database\Seeders\Support\CeeacDemoData;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $firstName = fake()->randomElement(CeeacDemoData::firstNames());
        $lastName = fake()->randomElement(CeeacDemoData::lastNames());

        return [
            'name'              => "{$firstName} {$lastName}",
            'first_name'        => $firstName,
            'last_name'         => $lastName,
            'email'             => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => static::$password ??= Hash::make('password'),
            'phone'             => fake()->optional()->phoneNumber(),
            'job_title'         => fake()->optional()->jobTitle(),
            'organisation_id'   => Organisation::factory(),
            'country_id'        => Country::factory(),
            'remember_token'    => Str::random(10),
            'preferred_language' => 'fr',
            'is_active'         => true,
            'last_login_at'     => now()->subDays(fake()->numberBetween(0, 30)),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function contributor(): static
    {
        return $this->state(fn () => [
            'job_title' => 'Analyste SIG',
        ]);
    }
}

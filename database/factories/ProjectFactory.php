<?php

namespace Database\Factories;

use App\Models\Organisation;
use App\Models\ThematicDomain;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $status = fake()->randomElement(['draft', 'active', 'on_hold', 'completed']);

        return [
            'lead_user_id'    => User::factory(),
            'organisation_id' => Organisation::query()->value('id'),
            'domain_id'       => ThematicDomain::query()->value('id'),
            'code'            => 'PRJ-' . strtoupper(Str::random(6)),
            'title'           => fake()->sentence(5),
            'description'     => fake()->paragraph(),
            'objectives'      => fake()->paragraph(),
            'status'          => $status,
            'priority'        => 'medium',
            'budget'          => fake()->randomFloat(2, 50000, 25000000),
            'currency_code'   => 'USD',
            'is_public'       => $status !== 'draft',
            'progress_percent' => $status === 'completed' ? 100 : fake()->numberBetween(0, 90),
            'start_date'      => now()->subMonths(fake()->numberBetween(1, 24))->toDateString(),
            'end_date'        => now()->addMonths(fake()->numberBetween(2, 24))->toDateString(),
            'metadata'        => ['donor' => fake()->company()],
        ];
    }

    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }

    public function public(): static
    {
        return $this->state(['is_public' => true]);
    }
}

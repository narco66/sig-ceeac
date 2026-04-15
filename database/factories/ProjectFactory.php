<?php

namespace Database\Factories;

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
        return [
            'lead_user_id'    => User::factory(),
            'code'            => 'PRJ-' . strtoupper(Str::random(6)),
            'title'           => fake()->words(4, true),
            'description'     => fake()->sentence(),
            'status'          => 'draft',
            'priority'        => 'medium',
            'is_public'       => false,
            'progress_percent' => 0,
            'currency_code'   => 'USD',
            'start_date'      => now()->toDateString(),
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

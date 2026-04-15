<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition(): array
    {
        return [
            'uploaded_by'  => User::factory(),
            'title'        => fake()->words(5, true),
            'description'  => fake()->sentence(),
            'type'         => fake()->randomElement(['report', 'guide', 'map', 'protocol']),
            'language'     => 'fr',
            'access_type'  => 'open',
            'status'       => 'draft',
            'file_name'    => fake()->word() . '.pdf',
            'file_path'    => 'documents/2026/01/' . fake()->md5() . '.pdf',
            'file_mime'    => 'application/pdf',
            'file_size_bytes' => fake()->numberBetween(10000, 5000000),
            'file_hash'    => fake()->sha256(),
            'download_count' => 0,
        ];
    }

    public function published(): static
    {
        return $this->state(['status' => 'published', 'access_type' => 'open']);
    }
}

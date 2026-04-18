<?php

namespace Database\Factories;

use App\Models\Organisation;
use App\Models\Project;
use App\Models\ThematicDomain;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition(): array
    {
        $published = fake()->boolean(45);

        return [
            'uploaded_by'  => User::factory(),
            'organisation_id' => Organisation::query()->value('id'),
            'project_id'      => Project::query()->value('id'),
            'domain_id'       => ThematicDomain::query()->value('id'),
            'title'        => fake()->sentence(5),
            'reference'    => 'DOC-' . strtoupper(Str::random(8)),
            'description'  => fake()->paragraph(),
            'type'         => fake()->randomElement(['report', 'map', 'protocol', 'standard', 'guide', 'technical_note', 'dataset_doc', 'legal', 'presentation']),
            'language'     => 'fr',
            'access_type'  => $published ? 'open' : fake()->randomElement(['restricted', 'confidential']),
            'status'       => $published ? 'published' : 'draft',
            'file_name'    => Str::slug(fake()->words(3, true)) . '.pdf',
            'file_path'    => 'documents/' . now()->format('Y/m') . '/' . Str::uuid() . '.pdf',
            'file_mime'    => 'application/pdf',
            'file_size_bytes' => fake()->numberBetween(10000, 5000000),
            'file_hash'    => fake()->sha256(),
            'document_date' => now()->subMonths(fake()->numberBetween(1, 24))->toDateString(),
            'publication_date' => $published ? now()->subDays(fake()->numberBetween(5, 180))->toDateString() : null,
            'author'       => fake()->name(),
            'version'      => 1,
            'download_count' => fake()->numberBetween(0, 250),
            'view_count'   => fake()->numberBetween(0, 700),
            'metadata'     => ['audience' => fake()->randomElement(['public', 'institutional'])],
        ];
    }

    public function published(): static
    {
        return $this->state(['status' => 'published', 'access_type' => 'open']);
    }
}

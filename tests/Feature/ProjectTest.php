<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRolesAndPermissions();
    }

    public function test_guest_cannot_access_projects(): void
    {
        $this->get(route('projects.index'))
            ->assertRedirect('/login');
    }

    public function test_reader_can_view_projects_index(): void
    {
        $this->actingAsReader();

        $this->get(route('projects.index'))
            ->assertOk()
            ->assertViewIs('projects.index');
    }

    public function test_contributor_can_create_project(): void
    {
        $user = $this->actingAsContributor();

        $response = $this->post(route('projects.store'), [
            'code'        => 'PRJ-TEST-001',
            'title'       => 'Cartographie des forêts',
            'description' => 'Description du projet',
            'status'      => 'active',
            'priority'    => 'high',
            'is_public'   => false,
            'progress_percent' => 0,
            'currency_code'    => 'XAF',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('projects', [
            'code'         => 'PRJ-TEST-001',
            'title'        => 'Cartographie des forêts',
            'lead_user_id' => $user->id,
        ]);

        // Le créateur doit être ajouté comme membre avec le rôle 'lead'
        $project = Project::where('code', 'PRJ-TEST-001')->first();
        $this->assertDatabaseHas('project_members', [
            'project_id' => $project->id,
            'user_id'    => $user->id,
            'role'       => 'lead',
        ]);
    }

    public function test_reader_cannot_create_project(): void
    {
        $this->actingAsReader();

        $this->get(route('projects.create'))
            ->assertForbidden();
    }

    public function test_contributor_can_view_public_project(): void
    {
        $this->actingAsContributor();
        $project = Project::factory()->create(['is_public' => true]);

        $this->get(route('projects.show', $project))
            ->assertOk()
            ->assertViewIs('projects.show');
    }

    public function test_contributor_cannot_view_private_project_of_others(): void
    {
        $this->actingAsContributor();
        $project = Project::factory()->create(['is_public' => false]);

        $this->get(route('projects.show', $project))
            ->assertForbidden();
    }

    public function test_lead_can_update_own_project(): void
    {
        $user = $this->actingAsContributor();
        $project = Project::factory()->create([
            'lead_user_id' => $user->id,
            'is_public'    => false,
        ]);
        $project->members()->attach($user->id, ['role' => 'lead', 'joined_at' => now()]);

        $this->put(route('projects.update', $project), [
            'code'             => $project->code,
            'title'            => 'Titre mis à jour',
            'status'           => 'active',
            'priority'         => 'medium',
            'is_public'        => false,
            'progress_percent' => 25,
            'currency_code'    => 'USD',
        ])->assertRedirect(route('projects.show', $project));

        $this->assertDatabaseHas('projects', [
            'id'               => $project->id,
            'title'            => 'Titre mis à jour',
            'progress_percent' => 25,
        ]);
    }

    public function test_project_code_must_be_unique(): void
    {
        $this->actingAsContributor();
        Project::factory()->create(['code' => 'PRJ-DUPCODE']);

        $this->post(route('projects.store'), [
            'code'        => 'PRJ-DUPCODE',
            'title'       => 'Autre projet',
            'status'      => 'draft',
            'priority'    => 'low',
            'is_public'   => false,
            'progress_percent' => 0,
            'currency_code'    => 'USD',
        ])->assertSessionHasErrors('code');
    }

    public function test_progress_percent_must_be_between_0_and_100(): void
    {
        $this->actingAsContributor();

        $this->post(route('projects.store'), [
            'code'             => 'PRJ-PROG-001',
            'title'            => 'Test projet',
            'status'           => 'draft',
            'priority'         => 'low',
            'is_public'        => false,
            'progress_percent' => 150,
            'currency_code'    => 'USD',
        ])->assertSessionHasErrors('progress_percent');
    }

    public function test_admin_can_delete_any_project(): void
    {
        $this->actingAsAdmin();
        $project = Project::factory()->create();

        $this->delete(route('projects.destroy', $project))
            ->assertRedirect(route('projects.index'));

        $this->assertSoftDeleted('projects', ['id' => $project->id]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Organisation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganisationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRolesAndPermissions();
    }

    public function test_guest_is_redirected_from_organisations_index(): void
    {
        $this->get(route('organisations.index'))
            ->assertRedirect('/login');
    }

    public function test_reader_can_view_organisations_index(): void
    {
        $this->actingAsReader();

        $this->get(route('organisations.index'))
            ->assertOk()
            ->assertViewIs('organisations.index');
    }

    public function test_contributor_cannot_access_create_form(): void
    {
        $this->actingAsContributor();

        $this->get(route('organisations.create'))
            ->assertForbidden();
    }

    public function test_admin_can_access_create_form(): void
    {
        $this->actingAsAdmin();

        $this->get(route('organisations.create'))
            ->assertOk()
            ->assertViewIs('organisations.create');
    }

    public function test_admin_can_create_organisation(): void
    {
        $this->actingAsAdmin();

        $response = $this->post(route('organisations.store'), [
            'name'      => 'Commission du Bassin du Lac Tchad',
            'acronym'   => 'CBLT',
            'type'      => 'international',
            'is_active' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('organisations', [
            'name'    => 'Commission du Bassin du Lac Tchad',
            'acronym' => 'CBLT',
            'type'    => 'international',
        ]);
    }

    public function test_organisation_name_is_required(): void
    {
        $this->actingAsAdmin();

        $this->post(route('organisations.store'), [
            'acronym' => 'TEST',
            'type'    => 'international',
        ])->assertSessionHasErrors('name');
    }

    public function test_admin_can_view_organisation(): void
    {
        $this->actingAsAdmin();
        $org = Organisation::factory()->create();

        $this->get(route('organisations.show', $org))
            ->assertOk()
            ->assertViewIs('organisations.show');
    }

    public function test_admin_can_update_organisation(): void
    {
        $this->actingAsAdmin();
        $org = Organisation::factory()->create();

        $this->put(route('organisations.update', $org), [
            'name'      => 'Nom mis à jour',
            'type'      => 'ministry',
            'is_active' => true,
        ])->assertRedirect(route('organisations.show', $org));

        $this->assertDatabaseHas('organisations', [
            'id'   => $org->id,
            'name' => 'Nom mis à jour',
        ]);
    }

    public function test_admin_can_delete_childless_organisation(): void
    {
        $this->actingAsAdmin();
        $org = Organisation::factory()->create();

        $this->delete(route('organisations.destroy', $org))
            ->assertRedirect(route('organisations.index'));

        $this->assertSoftDeleted('organisations', ['id' => $org->id]);
    }

    public function test_cannot_delete_organisation_with_children(): void
    {
        $this->actingAsAdmin();
        $parent = Organisation::factory()->create();
        Organisation::factory()->create(['parent_id' => $parent->id]);

        $this->delete(route('organisations.destroy', $parent))
            ->assertRedirect()
            ->assertSessionHas('error');
    }

    public function test_acronym_must_be_unique(): void
    {
        $this->actingAsAdmin();
        Organisation::factory()->create(['acronym' => 'CEEAC']);

        $this->post(route('organisations.store'), [
            'name'    => 'Autre organisation',
            'acronym' => 'CEEAC',
            'type'    => 'international',
        ])->assertSessionHasErrors('acronym');
    }
}

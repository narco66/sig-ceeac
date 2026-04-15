<?php

namespace Tests\Feature;

use App\Models\SigLayer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SigLayerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRolesAndPermissions();
    }

    // ── Accès non authentifié ────────────────────────────────────────────────

    public function test_guest_cannot_access_layers_index(): void
    {
        $this->get(route('layers.index'))
            ->assertRedirect('/login');
    }

    // ── Index ────────────────────────────────────────────────────────────────

    public function test_contributor_can_see_layers_index(): void
    {
        $this->actingAsContributor();

        $this->get(route('layers.index'))
            ->assertOk()
            ->assertViewIs('layers.index');
    }

    public function test_reader_can_see_layers_index(): void
    {
        $this->actingAsReader();

        $this->get(route('layers.index'))
            ->assertOk();
    }

    // ── Create ───────────────────────────────────────────────────────────────

    public function test_contributor_can_access_create_form(): void
    {
        $this->actingAsContributor();

        $this->get(route('layers.create'))
            ->assertOk()
            ->assertViewIs('layers.create');
    }

    public function test_reader_cannot_access_create_form(): void
    {
        $this->actingAsReader();

        $this->get(route('layers.create'))
            ->assertForbidden();
    }

    public function test_contributor_can_create_layer(): void
    {
        $user = $this->actingAsContributor();

        $response = $this->post(route('layers.store'), [
            'code'          => 'TEST-001',
            'name'          => 'Couche de test',
            'geometry_type' => 'POLYGON',
            'source_type'   => 'vector',
            'is_public'     => false,
            'is_queryable'  => true,
            'is_downloadable' => false,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('sig_layers', [
            'code'     => 'TEST-001',
            'name'     => 'Couche de test',
            'owner_id' => $user->id,
            'status'   => 'draft',
        ]);
    }

    public function test_layer_code_must_be_unique(): void
    {
        $this->actingAsContributor();
        SigLayer::factory()->create(['code' => 'DUPCODE']);

        $response = $this->post(route('layers.store'), [
            'code'          => 'DUPCODE',
            'name'          => 'Autre couche',
            'geometry_type' => 'POLYGON',
            'source_type'   => 'vector',
        ]);

        $response->assertSessionHasErrors('code');
    }

    // ── Show ─────────────────────────────────────────────────────────────────

    public function test_reader_can_view_published_layer(): void
    {
        $this->actingAsReader();
        $layer = SigLayer::factory()->published()->create();

        $this->get(route('layers.show', $layer))
            ->assertOk()
            ->assertViewIs('layers.show');
    }

    public function test_reader_cannot_view_draft_layer_of_another_user(): void
    {
        $this->actingAsReader();
        $layer = SigLayer::factory()->draft()->create(); // owned by another user via factory

        $this->get(route('layers.show', $layer))
            ->assertForbidden();
    }

    // ── Edit / Update ────────────────────────────────────────────────────────

    public function test_owner_can_edit_own_draft_layer(): void
    {
        $user = $this->actingAsContributor();
        $layer = SigLayer::factory()->draft()->create(['owner_id' => $user->id]);

        $this->get(route('layers.edit', $layer))
            ->assertOk()
            ->assertViewIs('layers.edit');
    }

    public function test_contributor_cannot_edit_another_users_layer(): void
    {
        $this->actingAsContributor();
        $layer = SigLayer::factory()->draft()->create(); // autre propriétaire

        $this->get(route('layers.edit', $layer))
            ->assertForbidden();
    }

    public function test_owner_can_update_own_layer(): void
    {
        $user = $this->actingAsContributor();
        $layer = SigLayer::factory()->draft()->create(['owner_id' => $user->id]);

        $this->put(route('layers.update', $layer), [
            'code'          => $layer->code,
            'name'          => 'Nom modifié',
            'geometry_type' => 'POLYGON',
            'source_type'   => 'vector',
            'is_public'     => false,
            'is_queryable'  => true,
            'is_downloadable' => false,
        ])->assertRedirect(route('layers.show', $layer));

        $this->assertDatabaseHas('sig_layers', [
            'id'   => $layer->id,
            'name' => 'Nom modifié',
        ]);
    }

    // ── Workflow transition ──────────────────────────────────────────────────

    public function test_owner_can_submit_own_draft_layer(): void
    {
        $user = $this->actingAsContributor();
        $layer = SigLayer::factory()->draft()->create(['owner_id' => $user->id]);

        $this->post(route('layers.transition', $layer), [
            'transition' => 'submitted',
        ])->assertRedirect();

        $this->assertDatabaseHas('sig_layers', [
            'id'     => $layer->id,
            'status' => 'submitted',
        ]);
    }

    public function test_contributor_cannot_validate_layer(): void
    {
        $user = $this->actingAsContributor();
        $layer = SigLayer::factory()->create([
            'owner_id' => $user->id,
            'status'   => 'under_review',
        ]);

        $this->post(route('layers.transition', $layer), [
            'transition' => 'validated',
        ])->assertForbidden();
    }

    public function test_validator_can_validate_layer(): void
    {
        $this->actingAsValidator();
        $owner = User::factory()->create();
        $layer = SigLayer::factory()->create([
            'owner_id' => $owner->id,
            'status'   => 'under_review',
        ]);

        $this->post(route('layers.transition', $layer), [
            'transition' => 'validated',
        ])->assertRedirect();

        $this->assertDatabaseHas('sig_layers', [
            'id'     => $layer->id,
            'status' => 'validated',
        ]);
    }

    // ── Delete ───────────────────────────────────────────────────────────────

    public function test_owner_can_delete_draft_layer(): void
    {
        $user = $this->actingAsContributor();
        $layer = SigLayer::factory()->draft()->create(['owner_id' => $user->id]);

        $this->delete(route('layers.destroy', $layer))
            ->assertRedirect(route('layers.index'));

        $this->assertSoftDeleted('sig_layers', ['id' => $layer->id]);
    }

    public function test_reader_cannot_delete_layer(): void
    {
        $this->actingAsReader();
        $layer = SigLayer::factory()->draft()->create();

        $this->delete(route('layers.destroy', $layer))
            ->assertForbidden();
    }
}

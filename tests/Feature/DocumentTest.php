<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRolesAndPermissions();
        Storage::fake('local');
    }

    public function test_guest_cannot_access_documents(): void
    {
        $this->get(route('documents.index'))
            ->assertRedirect('/login');
    }

    public function test_reader_can_view_documents_index(): void
    {
        $this->actingAsReader();

        $this->get(route('documents.index'))
            ->assertOk()
            ->assertViewIs('documents.index');
    }

    public function test_contributor_can_access_upload_form(): void
    {
        $this->actingAsContributor();

        $this->get(route('documents.create'))
            ->assertOk()
            ->assertViewIs('documents.create');
    }

    public function test_contributor_can_upload_document(): void
    {
        $user = $this->actingAsContributor();
        $file = UploadedFile::fake()->create('rapport.pdf', 100, 'application/pdf');

        $response = $this->post(route('documents.store'), [
            'title'       => 'Rapport annuel 2025',
            'type'        => 'report',
            'language'    => 'fr',
            'access_type' => 'open',
            'file'        => $file,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('documents', [
            'title'       => 'Rapport annuel 2025',
            'uploaded_by' => $user->id,
            'status'      => 'draft',
        ]);
    }

    public function test_document_upload_requires_file(): void
    {
        $this->actingAsContributor();

        $this->post(route('documents.store'), [
            'title'       => 'Document sans fichier',
            'type'        => 'report',
            'language'    => 'fr',
            'access_type' => 'open',
        ])->assertSessionHasErrors('file');
    }

    public function test_reader_can_download_open_published_document(): void
    {
        $this->actingAsReader();

        $fakeFile = UploadedFile::fake()->create('test.pdf', 50, 'application/pdf');
        Storage::disk('local')->put('documents/2026/01/test.pdf', $fakeFile->getContent());

        $doc = Document::factory()->published()->create([
            'file_path'   => 'documents/2026/01/test.pdf',
            'file_name'   => 'test.pdf',
            'file_mime'   => 'application/pdf',
            'access_type' => 'open',
        ]);

        $this->get(route('documents.download', $doc))
            ->assertOk();
    }

    public function test_reader_cannot_download_restricted_document(): void
    {
        $this->actingAsReader();
        $doc = Document::factory()->published()->create(['access_type' => 'restricted']);

        $this->get(route('documents.download', $doc))
            ->assertForbidden();
    }

    public function test_uploader_can_update_own_document(): void
    {
        $user = $this->actingAsContributor();
        $doc  = Document::factory()->create(['uploaded_by' => $user->id]);

        $this->put(route('documents.update', $doc), [
            'title'       => 'Titre mis à jour',
            'type'        => 'guide',
            'language'    => 'fr',
            'access_type' => 'open',
        ])->assertRedirect(route('documents.show', $doc));

        $this->assertDatabaseHas('documents', [
            'id'    => $doc->id,
            'title' => 'Titre mis à jour',
        ]);
    }

    public function test_contributor_cannot_edit_another_users_document(): void
    {
        $this->actingAsContributor();
        $doc = Document::factory()->create(); // autre propriétaire

        $this->get(route('documents.edit', $doc))
            ->assertForbidden();
    }

    public function test_owner_can_delete_draft_document(): void
    {
        $user = $this->actingAsContributor();
        $doc  = Document::factory()->create([
            'uploaded_by' => $user->id,
            'status'      => 'draft',
        ]);

        $this->delete(route('documents.destroy', $doc))
            ->assertRedirect(route('documents.index'));

        $this->assertSoftDeleted('documents', ['id' => $doc->id]);
    }

    public function test_workflow_submit_transition(): void
    {
        $user = $this->actingAsContributor();
        $doc  = Document::factory()->create([
            'uploaded_by' => $user->id,
            'status'      => 'draft',
        ]);

        $this->post(route('documents.transition', $doc), [
            'transition' => 'submitted',
        ])->assertRedirect();

        $this->assertDatabaseHas('documents', [
            'id'     => $doc->id,
            'status' => 'submitted',
        ]);
    }
}

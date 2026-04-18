<?php

namespace App\Http\Controllers;

use App\Enums\WorkflowStatus;
use App\Http\Controllers\Concerns\DispatchesWorkflowNotifications;
use App\Http\Requests\DocumentRequest;
use App\Models\Country;
use App\Models\Document;
use App\Models\Organisation;
use App\Models\Project;
use App\Models\ThematicDomain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    use DispatchesWorkflowNotifications;
    public function index(Request $request)
    {
        $this->authorize('viewAny', Document::class);

        $query = Document::with(['uploadedBy', 'organisation', 'domain'])
            ->orderByDesc('updated_at');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('title', 'ilike', "%{$s}%")
                  ->orWhere('reference', 'ilike', "%{$s}%")
                  ->orWhere('author', 'ilike', "%{$s}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('access_type')) {
            $query->where('access_type', $request->access_type);
        }

        $documents   = $query->paginate(20)->withQueryString();
        $statuses    = WorkflowStatus::cases();
        $types       = $this->types();
        $accessTypes = $this->accessTypes();

        return view('documents.index', compact('documents', 'statuses', 'types', 'accessTypes'));
    }

    public function create()
    {
        $this->authorize('create', Document::class);

        return view('documents.create', $this->formData());
    }

    public function store(DocumentRequest $request)
    {
        $this->authorize('create', Document::class);

        $data = $request->validated();
        $countries = $data['countries'] ?? [];
        unset($data['countries'], $data['file']);

        $data['uploaded_by'] = auth()->id();
        $data['status']      = WorkflowStatus::Draft->value;
        $data['version']     = 1;
        $data['language']    = $data['language'] ?? 'fr';

        // Gestion du fichier
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('documents/' . date('Y/m'), 'local');
            $data['file_path']       = $path;
            $data['file_name']       = $file->getClientOriginalName();
            $data['file_mime']       = $file->getMimeType();
            $data['file_size_bytes'] = $file->getSize();
            $data['file_hash']       = hash_file('sha256', $file->getRealPath());
        }

        $document = Document::create($data);
        $document->countries()->sync($countries);

        return redirect()->route('documents.show', $document)
            ->with('success', "Document « {$document->title} » ajouté.");
    }

    public function show(Document $document)
    {
        $this->authorize('view', $document);

        $document->load([
            'uploadedBy',
            'organisation',
            'project',
            'domain',
            'countries',
            'workflowHistory.user',
        ]);

        return view('documents.show', compact('document'));
    }

    public function edit(Document $document)
    {
        $this->authorize('update', $document);

        return view('documents.edit', array_merge(['document' => $document], $this->formData()));
    }

    public function update(DocumentRequest $request, Document $document)
    {
        $this->authorize('update', $document);

        $data = $request->validated();
        $countries = $data['countries'] ?? [];
        unset($data['countries'], $data['file']);

        // Nouveau fichier uploadé
        if ($request->hasFile('file')) {
            // Supprimer l'ancien
            if ($document->file_path) {
                Storage::disk('local')->delete($document->file_path);
            }
            $file = $request->file('file');
            $path = $file->store('documents/' . date('Y/m'), 'local');
            $data['file_path']       = $path;
            $data['file_name']       = $file->getClientOriginalName();
            $data['file_mime']       = $file->getMimeType();
            $data['file_size_bytes'] = $file->getSize();
            $data['file_hash']       = hash_file('sha256', $file->getRealPath());
        }

        $document->update($data);
        $document->countries()->sync($countries);

        return redirect()->route('documents.show', $document)
            ->with('success', "Document « {$document->title} » mis à jour.");
    }

    public function destroy(Document $document)
    {
        $this->authorize('delete', $document);

        if ($document->file_path) {
            Storage::disk('local')->delete($document->file_path);
        }

        $title = $document->title;
        $document->delete();

        return redirect()->route('documents.index')
            ->with('success', "Document « {$title} » supprimé.");
    }

    public function transition(Request $request, Document $document)
    {
        $this->authorize('transition', $document);

        $request->validate([
            'transition' => 'required|string',
            'comment'    => 'nullable|string|max:1000',
        ]);

        $newStatus = WorkflowStatus::tryFrom($request->transition);
        if (! $newStatus) {
            return back()->with('error', "Statut « {$request->transition} » invalide.");
        }

        try {
            $fromStatus = $document->status;
            $document->transitionWorkflowTo($newStatus, $request->comment);

            $this->notifyWorkflowTransition(
                $document, 'document', $document->title,
                $fromStatus, $newStatus->value,
                $request->user(), $request->comment,
            );

            \Illuminate\Support\Facades\Cache::forget('dashboard_kpis');
            \Illuminate\Support\Facades\Cache::forget('sidebar_pending_count');

            return back()->with('success', "Statut mis à jour : {$newStatus->label()}");
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function download(Document $document)
    {
        $this->authorize('download', $document);

        if (! $document->file_path || ! Storage::disk('local')->exists($document->file_path)) {
            return back()->with('error', 'Fichier introuvable.');
        }

        $document->increment('download_count');

        return Storage::disk('local')->download(
            $document->file_path,
            $document->file_name ?? basename($document->file_path)
        );
    }

    // ── Helpers ─────────────────────────────────────────────────────────────

    private function formData(): array
    {
        return [
            'organisations' => Organisation::active()->orderBy('name')->get(),
            'projects'      => Project::active()->orderBy('title')->get(),
            'domains'       => ThematicDomain::active()->get(),
            'countries'     => Country::members()->orderBy('name')->get(),
            'types'         => $this->types(),
            'accessTypes'   => $this->accessTypes(),
        ];
    }

    private function types(): array
    {
        return [
            'report'        => 'Rapport',
            'map'           => 'Carte',
            'protocol'      => 'Protocole',
            'standard'      => 'Standard / Norme',
            'guide'         => 'Guide / Manuel',
            'technical_note'=> 'Note technique',
            'dataset_doc'   => 'Documentation de données',
            'legal'         => 'Document juridique',
            'presentation'  => 'Présentation',
            'other'         => 'Autre',
        ];
    }

    private function accessTypes(): array
    {
        return [
            'open'         => ['label' => 'Ouvert',       'color' => 'success', 'icon' => 'bi-unlock'],
            'restricted'   => ['label' => 'Restreint',    'color' => 'warning', 'icon' => 'bi-lock'],
            'confidential' => ['label' => 'Confidentiel', 'color' => 'danger',  'icon' => 'bi-shield-lock'],
        ];
    }
}

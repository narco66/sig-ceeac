<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\Document;
use App\Models\Project;
use App\Models\SigLayer;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    private const MAX_PER_TYPE = 10;

    public function __invoke(Request $request)
    {
        $q = trim($request->get('q', ''));

        if (mb_strlen($q) < 2) {
            return view('search.index', ['q' => $q, 'results' => [], 'total' => 0]);
        }

        $like    = "%{$q}%";
        $user    = $request->user();
        $isAdmin = $user->hasAnyRole(['super-admin', 'admin']);

        // ── Couches SIG  (colonnes: name, abstract, code) ──────────────────────
        $layerQuery = SigLayer::query()
            ->where(fn($sq) => $sq
                ->where('name',     'ilike', $like)
                ->orWhere('code',    'ilike', $like)
                ->orWhere('abstract','ilike', $like)
            )
            ->with('category:id,name');

        if (! $isAdmin) {
            $layerQuery->where('status', 'published');
        }

        $layers = $layerQuery->limit(self::MAX_PER_TYPE)->get()
            ->map(fn($l) => [
                'type'     => 'layer',
                'label'    => 'Couche SIG',
                'icon'     => 'bi-layers-fill',
                'color'    => 'primary',
                'id'       => $l->id,
                'title'    => $l->name,
                'subtitle' => $l->category?->name ?? $l->code,
                'status'   => $l->status,
                'url'      => route('layers.show', $l->id),
            ]);

        // ── Datasets  (colonnes: title, description, code, keywords, format) ───
        $datasetQuery = Dataset::query()
            ->where(fn($sq) => $sq
                ->where('title',       'ilike', $like)
                ->orWhere('code',       'ilike', $like)
                ->orWhere('description','ilike', $like)
                ->orWhere('keywords',   'ilike', $like)
                ->orWhere('format',     'ilike', $like)
            );

        if (! $isAdmin) {
            $datasetQuery->where('status', 'published');
        }

        $datasets = $datasetQuery->limit(self::MAX_PER_TYPE)->get()
            ->map(fn($d) => [
                'type'     => 'dataset',
                'label'    => 'Dataset',
                'icon'     => 'bi-database-fill',
                'color'    => 'success',
                'id'       => $d->id,
                'title'    => $d->title,
                'subtitle' => strtoupper($d->format ?? '—'),
                'status'   => $d->status,
                'url'      => route('datasets.show', $d->id),
            ]);

        // ── Documents  (colonnes: title, description, author, type) ───────────
        $docQuery = Document::query()
            ->where(fn($sq) => $sq
                ->where('title',       'ilike', $like)
                ->orWhere('description','ilike', $like)
                ->orWhere('author',     'ilike', $like)
                ->orWhere('type',       'ilike', $like)
            );

        if (! $isAdmin) {
            $docQuery->where('status', 'published');
        }

        $documents = $docQuery->limit(self::MAX_PER_TYPE)->get()
            ->map(fn($d) => [
                'type'     => 'document',
                'label'    => 'Document',
                'icon'     => 'bi-file-earmark-fill',
                'color'    => 'warning',
                'id'       => $d->id,
                'title'    => $d->title,
                'subtitle' => strtoupper($d->type ?? '—'),
                'status'   => $d->status,
                'url'      => route('documents.show', $d->id),
            ]);

        // ── Projets  (colonnes: title, description, code) ─────────────────────
        $projectQuery = Project::query()
            ->where(fn($sq) => $sq
                ->where('title',       'ilike', $like)
                ->orWhere('code',       'ilike', $like)
                ->orWhere('description','ilike', $like)
            );

        if (! $isAdmin) {
            $projectQuery->where('status', 'active');
        }

        $projects = $projectQuery->limit(self::MAX_PER_TYPE)->get()
            ->map(fn($p) => [
                'type'     => 'project',
                'label'    => 'Projet',
                'icon'     => 'bi-kanban-fill',
                'color'    => 'info',
                'id'       => $p->id,
                'title'    => $p->title,
                'subtitle' => $p->code ?? '—',
                'status'   => $p->status ?? '—',
                'url'      => route('projects.show', $p->id),
            ]);

        $results = [
            'layers'    => $layers,
            'datasets'  => $datasets,
            'documents' => $documents,
            'projects'  => $projects,
        ];

        $total = $layers->count() + $datasets->count() + $documents->count() + $projects->count();

        return view('search.index', compact('q', 'results', 'total'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Enums\WorkflowStatus;
use App\Http\Controllers\Concerns\DispatchesWorkflowNotifications;
use App\Models\Dataset;
use App\Models\Document;
use App\Models\SigLayer;
use Illuminate\Http\Request;

class ValidationController extends Controller
{
    use DispatchesWorkflowNotifications;

    // ── File de validation (index) ────────────────────────────────────────────

    public function index(Request $request)
    {
        $this->authorize('validate-layers');   // une permission de validation suffit

        $type   = $request->get('type', 'all');     // all | layers | datasets | documents
        $status = $request->get('status', 'all');   // all | submitted | under_review
        $perPage = 20;

        $pending = ['submitted', 'under_review'];
        $filterStatus = in_array($status, $pending) ? [$status] : $pending;

        // ── Couches ──────────────────────────────────────────────────────────
        $layers = collect();
        if ($type === 'all' || $type === 'layers') {
            $layers = SigLayer::whereIn('status', $filterStatus)
                ->with(['category:id,name', 'owner:id,name'])
                ->orderBy('status')
                ->orderBy('updated_at')
                ->get()
                ->map(fn($l) => [
                    'type'       => 'layer',
                    'model'      => $l,
                    'id'         => $l->id,
                    'title'      => $l->name,
                    'subtitle'   => $l->category?->name ?? $l->code,
                    'status'     => $l->status,
                    'owner'      => $l->owner?->name ?? '—',
                    'updated_at' => $l->updated_at,
                    'show_url'   => route('layers.show', $l->id),
                    'trans_url'  => route('layers.transition', $l->id),
                    'transitions'=> WorkflowStatus::from($l->status)->allowedTransitions(),
                ]);
        }

        // ── Datasets ──────────────────────────────────────────────────────────
        $datasets = collect();
        if ($type === 'all' || $type === 'datasets') {
            $datasets = Dataset::whereIn('status', $filterStatus)
                ->with(['owner:id,name'])
                ->orderBy('status')
                ->orderBy('updated_at')
                ->get()
                ->map(fn($d) => [
                    'type'       => 'dataset',
                    'model'      => $d,
                    'id'         => $d->id,
                    'title'      => $d->title,
                    'subtitle'   => strtoupper($d->format ?? '—'),
                    'status'     => $d->status,
                    'owner'      => $d->owner?->name ?? '—',
                    'updated_at' => $d->updated_at,
                    'show_url'   => route('datasets.show', $d->id),
                    'trans_url'  => route('datasets.transition', $d->id),
                    'transitions'=> WorkflowStatus::from($d->status)->allowedTransitions(),
                ]);
        }

        // ── Documents ──────────────────────────────────────────────────────────
        $documents = collect();
        if ($type === 'all' || $type === 'documents') {
            $documents = Document::whereIn('status', $filterStatus)
                ->with(['uploadedBy:id,name'])
                ->orderBy('status')
                ->orderBy('updated_at')
                ->get()
                ->map(fn($doc) => [
                    'type'       => 'document',
                    'model'      => $doc,
                    'id'         => $doc->id,
                    'title'      => $doc->title,
                    'subtitle'   => strtoupper($doc->type ?? '—'),
                    'status'     => $doc->status,
                    'owner'      => $doc->uploadedBy?->name ?? '—',
                    'updated_at' => $doc->updated_at,
                    'show_url'   => route('documents.show', $doc->id),
                    'trans_url'  => route('documents.transition', $doc->id),
                    'transitions'=> WorkflowStatus::from($doc->status)->allowedTransitions(),
                ]);
        }

        $items = $layers->merge($datasets)->merge($documents)
            ->sortBy('updated_at')
            ->values();

        $totals = [
            'all'       => $layers->count() + $datasets->count() + $documents->count(),
            'layers'    => SigLayer::whereIn('status', $pending)->count(),
            'datasets'  => Dataset::whereIn('status', $pending)->count(),
            'documents' => Document::whereIn('status', $pending)->count(),
        ];

        return view('validation.index', compact('items', 'totals', 'type', 'status'));
    }
}

<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProjectsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(private array $filters = []) {}

    public function title(): string
    {
        return 'Projets';
    }

    public function query()
    {
        return Project::with(['lead', 'countries'])
            ->when($this->filters['status'] ?? null, fn($q, $v) => $q->where('status', $v))
            ->when($this->filters['is_public'] ?? null, fn($q, $v) => $q->where('is_public', (bool) $v))
            ->orderBy('name');
    }

    public function headings(): array
    {
        return [
            'ID', 'Nom', 'Code', 'Organisation lead', 'Statut',
            'Public', 'Avancement (%)', 'Budget',
            'Date début', 'Date fin', 'Pays membres',
            'Nb couches', 'Créé le', 'Modifié le',
        ];
    }

    public function map($project): array
    {
        return [
            $project->id,
            $project->name,
            $project->code ?? '—',
            $project->lead?->name ?? '—',
            $project->status,
            $project->is_public ? 'Oui' : 'Non',
            $project->progress_percent ?? 0,
            $project->budget ? number_format($project->budget, 2, ',', ' ') . ' ' . ($project->budget_currency ?? '') : '—',
            $project->start_date?->format('d/m/Y') ?? '—',
            $project->end_date?->format('d/m/Y') ?? '—',
            $project->countries->pluck('name')->join(', ') ?: '—',
            $project->layers_count ?? $project->layers()->count(),
            $project->created_at->format('d/m/Y H:i'),
            $project->updated_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1A3A5C']],
            ],
        ];
    }
}

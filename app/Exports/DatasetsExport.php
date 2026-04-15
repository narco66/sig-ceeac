<?php

namespace App\Exports;

use App\Models\Dataset;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DatasetsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(private array $filters = []) {}

    public function title(): string
    {
        return 'Jeux de données';
    }

    public function query()
    {
        return Dataset::with(['organisation', 'thematicDomain', 'country'])
            ->when($this->filters['status'] ?? null, fn($q, $v) => $q->where('status', $v))
            ->when($this->filters['format'] ?? null, fn($q, $v) => $q->where('format', $v))
            ->when($this->filters['country_id'] ?? null, fn($q, $v) => $q->where('country_id', $v))
            ->orderBy('title');
    }

    public function headings(): array
    {
        return [
            'ID', 'Titre', 'Code', 'Organisation', 'Domaine thématique',
            'Pays', 'Format', 'Type accès', 'Statut',
            'Version', 'Taille (octets)', 'Nb entités',
            'Période début', 'Période fin', 'Résolution',
            'Créé le', 'Modifié le',
        ];
    }

    public function map($dataset): array
    {
        return [
            $dataset->id,
            $dataset->title,
            $dataset->code ?? '—',
            $dataset->organisation?->name ?? '—',
            $dataset->thematicDomain?->name ?? '—',
            $dataset->country?->name ?? '—',
            $dataset->format ?? '—',
            $dataset->access_type ?? '—',
            $dataset->status,
            $dataset->version ?? '—',
            $dataset->file_size ?? '—',
            $dataset->feature_count ?? '—',
            $dataset->temporal_start?->format('d/m/Y') ?? '—',
            $dataset->temporal_end?->format('d/m/Y') ?? '—',
            $dataset->spatial_resolution ?? '—',
            $dataset->created_at->format('d/m/Y H:i'),
            $dataset->updated_at->format('d/m/Y H:i'),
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

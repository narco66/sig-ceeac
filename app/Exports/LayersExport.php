<?php

namespace App\Exports;

use App\Models\SigLayer;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LayersExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(private array $filters = []) {}

    public function title(): string
    {
        return 'Couches SIG';
    }

    public function query()
    {
        return SigLayer::with(['category', 'organisation', 'crs'])
            ->when($this->filters['status'] ?? null, fn($q, $v) => $q->where('status', $v))
            ->when($this->filters['category_id'] ?? null, fn($q, $v) => $q->where('category_id', $v))
            ->orderBy('name');
    }

    public function headings(): array
    {
        return [
            'ID', 'Code', 'Nom', 'Catégorie', 'Organisation',
            'Type géométrie', 'Source', 'Statut',
            'Public', 'Interrogeable', 'Téléchargeable',
            'SRC', 'Workspace GeoServer', 'Couche GeoServer',
            'Nb entités', 'Date données', 'Créé le', 'Modifié le',
        ];
    }

    public function map($layer): array
    {
        return [
            $layer->id,
            $layer->code,
            $layer->name,
            $layer->category?->name ?? '—',
            $layer->organisation?->name ?? '—',
            $layer->geometry_type,
            $layer->source_type,
            $layer->status,
            $layer->is_public ? 'Oui' : 'Non',
            $layer->is_queryable ? 'Oui' : 'Non',
            $layer->is_downloadable ? 'Oui' : 'Non',
            $layer->crs?->code ?? '—',
            $layer->geoserver_workspace ?? '—',
            $layer->geoserver_layer ?? '—',
            $layer->feature_count ?? '—',
            $layer->data_date?->format('d/m/Y') ?? '—',
            $layer->created_at->format('d/m/Y H:i'),
            $layer->updated_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1A3A5C']], 'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']]],
        ];
    }
}

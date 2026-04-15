<?php

namespace App\Exports;

use App\Models\Document;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DocumentsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    public function __construct(private array $filters = []) {}

    public function title(): string
    {
        return 'Documents';
    }

    public function query()
    {
        return Document::with(['organisation', 'country'])
            ->when($this->filters['status'] ?? null, fn($q, $v) => $q->where('status', $v))
            ->when($this->filters['type'] ?? null, fn($q, $v) => $q->where('type', $v))
            ->when($this->filters['country_id'] ?? null, fn($q, $v) => $q->where('country_id', $v))
            ->orderBy('title');
    }

    public function headings(): array
    {
        return [
            'ID', 'Titre', 'Type', 'Organisation', 'Pays',
            'Auteurs', 'Année publication', 'Langue',
            'Accès', 'Statut', 'Nb téléchargements',
            'Taille fichier (octets)', 'Extension',
            'Créé le', 'Modifié le',
        ];
    }

    public function map($document): array
    {
        return [
            $document->id,
            $document->title,
            $document->type ?? '—',
            $document->organisation?->name ?? '—',
            $document->country?->name ?? '—',
            $document->authors ?? '—',
            $document->publication_year ?? '—',
            $document->language ?? '—',
            $document->access_type ?? '—',
            $document->status,
            $document->download_count ?? 0,
            $document->file_size ?? '—',
            $document->file_extension ?? '—',
            $document->created_at->format('d/m/Y H:i'),
            $document->updated_at->format('d/m/Y H:i'),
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

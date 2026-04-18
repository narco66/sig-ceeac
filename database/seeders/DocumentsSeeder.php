<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DocumentsSeeder extends Seeder
{
    public function run(): void
    {
        $organisationIds = DB::table('organisations')->pluck('id', 'acronym');
        $domainIds = DB::table('thematic_domains')->pluck('id', 'code');
        $countryIds = DB::table('countries')->pluck('id', 'iso2');
        $projectIds = DB::table('projects')->pluck('id', 'code');
        $userIds = DB::table('users')->pluck('id', 'email');

        $documents = [
            ['title' => 'Rapport annuel CEEAC 2024', 'reference' => 'CEEAC-RA-2024', 'type' => 'report', 'status' => 'published', 'access_type' => 'open', 'organisation' => 'CEEAC', 'domain' => 'ADM', 'project' => null, 'author' => 'Commission de la CEEAC', 'countries' => ['AO', 'BI', 'CM', 'CF', 'CG', 'CD', 'GA', 'GQ', 'RW', 'ST', 'TD'], 'uploader' => 'r.nkeng@sig-ceeac.org'],
            ['title' => 'Guide technique GeoServer et publication OGC', 'reference' => 'SIG-GEOSTACK-2024', 'type' => 'guide', 'status' => 'published', 'access_type' => 'restricted', 'organisation' => 'INC', 'domain' => 'ADM', 'project' => 'PRJ-SIG-CEEAC-01', 'author' => 'Rodrigue Nkeng Essomba', 'countries' => ['CM', 'GA', 'CG'], 'uploader' => 'r.nkeng@sig-ceeac.org'],
            ['title' => 'Note technique harmonisation des referentiels geodesiques', 'reference' => 'SIG-GEODESIE-2024', 'type' => 'technical_note', 'status' => 'published', 'access_type' => 'open', 'organisation' => 'INC', 'domain' => 'ADM', 'project' => 'PRJ-ADM-CEEAC-01', 'author' => 'Emmanuel Nguema Obame', 'countries' => ['AO', 'CM', 'CG', 'CD', 'GA', 'TD'], 'uploader' => 'e.nguema@sig-ceeac.org'],
            ['title' => 'Plan directeur SIG-CEEAC 2025-2030', 'reference' => 'SIG-MASTERPLAN-2030', 'type' => 'standard', 'status' => 'published', 'access_type' => 'open', 'organisation' => 'CEEAC', 'domain' => 'ADM', 'project' => 'PRJ-SIG-CEEAC-01', 'author' => 'Direction SIG regionale', 'countries' => ['AO', 'BI', 'CM', 'CF', 'CG', 'CD', 'GA', 'GQ', 'RW', 'ST', 'TD'], 'uploader' => 'e.nguema@sig-ceeac.org'],
            ['title' => 'Rapport infrastructures routieres et corridors 2024', 'reference' => 'PAIRAC-2024-R1', 'type' => 'report', 'status' => 'published', 'access_type' => 'restricted', 'organisation' => 'CEEAC', 'domain' => 'TRN', 'project' => 'PRJ-INF-CEEAC-01', 'author' => 'Direction infrastructures CEEAC', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'TD'], 'uploader' => 'jp.mvondo@sig-ceeac.org'],
            ['title' => 'Cartes des corridors prioritaires et postes frontieres', 'reference' => 'PAIRAC-ATLAS-2024', 'type' => 'map', 'status' => 'published', 'access_type' => 'open', 'organisation' => 'CEEAC', 'domain' => 'TRN', 'project' => 'PRJ-INF-CEEAC-01', 'author' => 'Jean-Pierre Mvondo Abessolo', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'TD'], 'uploader' => 'jp.mvondo@sig-ceeac.org'],
            ['title' => 'Rapport de validation interconnexions haute tension', 'reference' => 'PEAC-VAL-2024', 'type' => 'report', 'status' => 'validated', 'access_type' => 'restricted', 'organisation' => 'CEEAC', 'domain' => 'ENE', 'project' => 'PRJ-ENE-CEEAC-01', 'author' => 'Alain Kabongo Mutombo', 'countries' => ['CM', 'CG', 'CD', 'GA', 'AO'], 'uploader' => 'a.kabongo@sig-ceeac.org'],
            ['title' => 'Dossier de projet amenagements hydroelectriques', 'reference' => 'PEAC-HYDRO-2024', 'type' => 'dataset_doc', 'status' => 'draft', 'access_type' => 'restricted', 'organisation' => 'CEEAC', 'domain' => 'ENE', 'project' => 'PRJ-ENE-CEEAC-01', 'author' => 'Cellule energie regionale', 'countries' => ['CM', 'CG', 'CD', 'GA', 'AO'], 'uploader' => 'a.kabongo@sig-ceeac.org'],
            ['title' => 'Rapport forestier regional Bassin du Congo 2024', 'reference' => 'COMIFAC-RAP-2024', 'type' => 'report', 'status' => 'published', 'access_type' => 'open', 'organisation' => 'COMIFAC', 'domain' => 'FOR', 'project' => 'PRJ-FOR-CEEAC-01', 'author' => 'Theodore Eboumbou Mbassi', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'GQ'], 'uploader' => 't.eboumbou@sig-ceeac.org'],
            ['title' => 'Protocole de suivi des paysages transfrontaliers', 'reference' => 'COMIFAC-PROT-2024', 'type' => 'protocol', 'status' => 'published', 'access_type' => 'restricted', 'organisation' => 'COMIFAC', 'domain' => 'BIO', 'project' => 'PRJ-BIO-CEEAC-01', 'author' => 'Prosper Assoumou Nna', 'countries' => ['CM', 'CF', 'CG', 'GA', 'GQ', 'RW'], 'uploader' => 'p.assoumou@sig-ceeac.org'],
            ['title' => 'Atlas des aires protegees et habitats critiques', 'reference' => 'BIO-ATLAS-2024', 'type' => 'map', 'status' => 'published', 'access_type' => 'open', 'organisation' => 'ANPN', 'domain' => 'BIO', 'project' => 'PRJ-BIO-CEEAC-01', 'author' => 'Agence nationale des parcs nationaux', 'countries' => ['CM', 'CF', 'CG', 'GA', 'GQ', 'RW'], 'uploader' => 'p.assoumou@sig-ceeac.org'],
            ['title' => 'Guide de saisie et controle qualite des observations hydro-meteo', 'reference' => 'CLI-GUIDE-2024', 'type' => 'guide', 'status' => 'under_review', 'access_type' => 'restricted', 'organisation' => 'CEEAC', 'domain' => 'CLI', 'project' => 'PRJ-CLI-CEEAC-01', 'author' => 'Leontine Ateba Essomba', 'countries' => ['CM', 'CF', 'CG', 'CD', 'TD', 'GA'], 'uploader' => 'l.ateba@sig-ceeac.org'],
            ['title' => 'Rapport risques d inondation et vulnerabilite climatique', 'reference' => 'CLI-RISK-2024', 'type' => 'report', 'status' => 'submitted', 'access_type' => 'restricted', 'organisation' => 'CEEAC', 'domain' => 'CLI', 'project' => 'PRJ-CLI-CEEAC-01', 'author' => 'Isabelle Lubamba Nkulu', 'countries' => ['CM', 'CF', 'CG', 'CD', 'GA', 'TD'], 'uploader' => 'i.lubamba@sig-ceeac.org'],
            ['title' => 'Dossier programme eau et assainissement rural', 'reference' => 'PEAU-AC-2024', 'type' => 'report', 'status' => 'published', 'access_type' => 'restricted', 'organisation' => 'CEEAC', 'domain' => 'EAU', 'project' => 'PRJ-EAU-CEEAC-01', 'author' => 'Coordination eau regionale', 'countries' => ['CM', 'CF', 'TD', 'CD', 'CG', 'BI'], 'uploader' => 'l.ateba@sig-ceeac.org'],
            ['title' => 'Note technique evolution du Lac Tchad et pression hydrique', 'reference' => 'LAC-TCHAD-NT-2024', 'type' => 'technical_note', 'status' => 'published', 'access_type' => 'open', 'organisation' => 'ABLT-TD', 'domain' => 'EAU', 'project' => 'PRJ-EAU-LT-01', 'author' => 'Sylvie Mahamat Nour', 'countries' => ['TD', 'CM'], 'uploader' => 's.mahamat@sig-ceeac.org'],
            ['title' => 'Protocole d acces et partage de donnees geospatiales', 'reference' => 'CEEAC-DATA-PROT-2024', 'type' => 'legal', 'status' => 'published', 'access_type' => 'open', 'organisation' => 'CEEAC', 'domain' => 'ADM', 'project' => null, 'author' => 'Direction juridique CEEAC', 'countries' => ['AO', 'BI', 'CM', 'CF', 'CG', 'CD', 'GA', 'GQ', 'RW', 'ST', 'TD'], 'uploader' => 'e.nguema@sig-ceeac.org'],
            ['title' => 'Cartographie des etablissements de sante prioritaires', 'reference' => 'SAN-ATLAS-2024', 'type' => 'presentation', 'status' => 'published', 'access_type' => 'open', 'organisation' => 'PNUD', 'domain' => 'SAN', 'project' => 'PRJ-SAN-CEEAC-01', 'author' => 'Rebecca Uwamahoro', 'countries' => ['CM', 'CD', 'CG', 'CF', 'GA'], 'uploader' => 'r.uwamahoro@sig-ceeac.org'],
            ['title' => 'Rapport securite alimentaire et bassins de production', 'reference' => 'AGR-RAP-2024', 'type' => 'report', 'status' => 'published', 'access_type' => 'open', 'organisation' => 'FAO', 'domain' => 'AGR', 'project' => 'PRJ-AGR-CEEAC-01', 'author' => 'Ange-Felicite Nzeka Doungoumbe', 'countries' => ['CM', 'CF', 'CG', 'CD', 'TD', 'BI', 'RW'], 'uploader' => 'af.nzeka@sig-ceeac.org'],
            ['title' => 'Guide d exploitation des datasets open data', 'reference' => 'OD-GUIDE-2024', 'type' => 'guide', 'status' => 'published', 'access_type' => 'open', 'organisation' => 'CEEAC', 'domain' => 'ADM', 'project' => 'PRJ-SIG-CEEAC-01', 'author' => 'Equipe SIG-CEEAC', 'countries' => ['AO', 'BI', 'CM', 'CF', 'CG', 'CD', 'GA', 'GQ', 'RW', 'ST', 'TD'], 'uploader' => 'r.nkeng@sig-ceeac.org'],
            ['title' => 'Dossier preparatoire integration economique et postes frontieres', 'reference' => 'GOV-PF-2025', 'type' => 'presentation', 'status' => 'draft', 'access_type' => 'restricted', 'organisation' => 'CEEAC', 'domain' => 'ECO', 'project' => 'PRJ-GOV-CEEAC-01', 'author' => 'Paul Nzambi Kiala', 'countries' => ['AO', 'BI', 'CM', 'CF', 'CG', 'CD', 'GA', 'GQ', 'RW', 'ST', 'TD'], 'uploader' => 'p.nzambi@sig-ceeac.org'],
        ];

        foreach ($documents as $index => $document) {
            DB::table('documents')->updateOrInsert(
                ['reference' => $document['reference']],
                [
                    'uploaded_by' => $userIds[$document['uploader']] ?? null,
                    'organisation_id' => $organisationIds[$document['organisation']] ?? null,
                    'project_id' => $document['project'] ? ($projectIds[$document['project']] ?? null) : null,
                    'domain_id' => $domainIds[$document['domain']] ?? null,
                    'title' => $document['title'],
                    'reference' => $document['reference'],
                    'description' => $this->descriptionFor($document['title']),
                    'type' => $document['type'],
                    'status' => $document['status'],
                    'access_type' => $document['access_type'],
                    'file_path' => 'documents/demo/' . strtolower($document['reference']) . '.pdf',
                    'file_name' => strtolower($document['reference']) . '.pdf',
                    'file_mime' => 'application/pdf',
                    'file_size_bytes' => 900000 + ($index * 170000),
                    'file_hash' => hash('sha256', $document['reference']),
                    'language' => 'fr',
                    'document_date' => now()->subMonths(18 - min($index, 12))->toDateString(),
                    'publication_date' => in_array($document['status'], ['published', 'validated'], true) ? now()->subDays(10 + ($index * 3))->toDateString() : null,
                    'author' => $document['author'],
                    'version' => 1,
                    'download_count' => in_array($document['status'], ['published', 'validated'], true) ? 30 + ($index * 9) : 0,
                    'view_count' => 50 + ($index * 12),
                    'validation_notes' => $document['status'] === 'validated' ? 'Document techniquement conforme et diffusable.' : null,
                    'metadata' => json_encode(['countries' => $document['countries'], 'seed' => 'demo']),
                    'updated_at' => now(),
                    'created_at' => now()->subMonths(6),
                ]
            );

            $documentId = DB::table('documents')->where('reference', $document['reference'])->value('id');
            if (! $documentId) {
                continue;
            }

            DB::table('document_country')->where('document_id', $documentId)->delete();
            foreach ($document['countries'] as $countryIso) {
                if (isset($countryIds[$countryIso])) {
                    DB::table('document_country')->insertOrIgnore([
                        'document_id' => $documentId,
                        'country_id' => $countryIds[$countryIso],
                    ]);
                }
            }
        }
    }

    private function descriptionFor(string $title): string
    {
        return "{$title} fait partie du corpus documentaire de demonstration et alimente recherche, workflow, detail projet, statistiques de telechargement et reporting.";
    }
}

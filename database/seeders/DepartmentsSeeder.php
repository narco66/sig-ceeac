<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentsSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            ['name' => 'Direction SIG et innovation', 'code' => 'SIG'],
            ['name' => 'Planification et suivi des projets', 'code' => 'PSP'],
            ['name' => 'Donnees et interoparabilite', 'code' => 'DINT'],
            ['name' => 'Analyse spatiale et reporting', 'code' => 'ASR'],
        ];

        $organisations = DB::table('organisations')
            ->where('is_active', true)
            ->orderBy('id')
            ->get(['id', 'acronym']);

        foreach ($organisations as $organisation) {
            foreach ($templates as $index => $template) {
                DB::table('departments')->updateOrInsert(
                    ['organisation_id' => $organisation->id, 'code' => $organisation->acronym . '-' . $template['code']],
                    [
                        'organisation_id' => $organisation->id,
                        'parent_id' => null,
                        'name' => $template['name'],
                        'code' => $organisation->acronym . '-' . $template['code'],
                        'description' => 'Departement de demonstration alimente pour la navigation institutionnelle.',
                        'is_active' => true,
                        'updated_at' => now(),
                        'created_at' => now()->subDays(30 - $index),
                    ]
                );
            }
        }
    }
}

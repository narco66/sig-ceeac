<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $now      = now();
        $countries = DB::table('countries')->pluck('id', 'iso2');
        $orgs     = DB::table('organisations')->pluck('id', 'acronym');

        /*
         * Utilisateurs réalistes : prénom, nom, email, pays, organisation, rôle, titre
         */
        $users = [
            // ── Super Admin CEEAC ──────────────────────────────────────────
            [
                'first' => 'Rodrigue', 'last' => 'Nkeng Essomba',
                'email' => 'r.nkeng@sig-ceeac.org', 'iso' => 'CM', 'org' => 'INC',
                'role' => 'super-admin', 'title' => 'Responsable Technique SIG',
                'pass' => 'SIG-CEEAC@2026!',
            ],
            // ── Admins ─────────────────────────────────────────────────────
            [
                'first' => 'Emmanuel', 'last' => 'Nguema Obame',
                'email' => 'e.nguema@sig-ceeac.org', 'iso' => 'GA', 'org' => 'CNTG',
                'role' => 'admin', 'title' => 'Directeur des Systèmes d\'Information Géographique',
                'pass' => 'CEEAC@Admin2026',
            ],
            [
                'first' => 'Pierre-Claude', 'last' => 'Moungounga',
                'email' => 'pc.moungounga@sig-ceeac.org', 'iso' => 'CG', 'org' => 'IGN-CG',
                'role' => 'admin', 'title' => 'Chef du Département Cartographie',
                'pass' => 'CEEAC@Admin2026',
            ],
            [
                'first' => 'Paul', 'last' => 'Nzambi Kiala',
                'email' => 'p.nzambi@sig-ceeac.org', 'iso' => 'AO', 'org' => 'IGCA',
                'role' => 'admin', 'title' => 'Coordinateur SIG Régional',
                'pass' => 'CEEAC@Admin2026',
            ],
            [
                'first' => 'Oumarou', 'last' => 'Abbo Mahamat',
                'email' => 'o.abbo@sig-ceeac.org', 'iso' => 'TD', 'org' => 'INC-TD',
                'role' => 'admin', 'title' => 'Directeur Général de la Géomatique',
                'pass' => 'CEEAC@Admin2026',
            ],
            // ── Validateurs ────────────────────────────────────────────────
            [
                'first' => 'Alain', 'last' => 'Kabongo Mutombo',
                'email' => 'a.kabongo@sig-ceeac.org', 'iso' => 'CD', 'org' => 'IGC',
                'role' => 'validator', 'title' => 'Expert SIG Senior — Infrastructure',
                'pass' => 'CEEAC@Valid2026',
            ],
            [
                'first' => 'Dr Prosper', 'last' => 'Assoumou Nna',
                'email' => 'p.assoumou@sig-ceeac.org', 'iso' => 'GA', 'org' => 'ANPN',
                'role' => 'validator', 'title' => 'Expert Environnement & Biodiversité',
                'pass' => 'CEEAC@Valid2026',
            ],
            [
                'first' => 'Théodore', 'last' => 'Eboumbou Mbassi',
                'email' => 't.eboumbou@sig-ceeac.org', 'iso' => 'CM', 'org' => 'MINFOF',
                'role' => 'validator', 'title' => 'Ingénieur Forestier — Données SIG',
                'pass' => 'CEEAC@Valid2026',
            ],
            [
                'first' => 'Isabelle', 'last' => 'Lubamba Nkulu',
                'email' => 'i.lubamba@sig-ceeac.org', 'iso' => 'CD', 'org' => 'ACE',
                'role' => 'validator', 'title' => 'Experte SIG Environnementale',
                'pass' => 'CEEAC@Valid2026',
            ],
            [
                'first' => 'Jean-Pierre', 'last' => 'Mvondo Abessolo',
                'email' => 'jp.mvondo@sig-ceeac.org', 'iso' => 'CM', 'org' => 'MINTP',
                'role' => 'validator', 'title' => 'Chef de Service Cartographie Routière',
                'pass' => 'CEEAC@Valid2026',
            ],
            [
                'first' => 'Dominique', 'last' => 'Nguema Mikolo',
                'email' => 'd.nguema@sig-ceeac.org', 'iso' => 'GQ', 'org' => 'MPMA-GQ',
                'role' => 'validator', 'title' => 'Responsable Données Géospatiales',
                'pass' => 'CEEAC@Valid2026',
            ],
            // ── Contributeurs ─────────────────────────────────────────────
            [
                'first' => 'Marie-Claire', 'last' => 'Tsafack Nkoa',
                'email' => 'mc.tsafack@sig-ceeac.org', 'iso' => 'CM', 'org' => 'INC',
                'role' => 'contributor', 'title' => 'Géomaticienne',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Patricia', 'last' => 'Itoua Mabiala',
                'email' => 'p.itoua@sig-ceeac.org', 'iso' => 'CG', 'org' => 'MAT-CG',
                'role' => 'contributor', 'title' => 'Analyste SIG',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Joseph', 'last' => 'Lukasa Mwamba',
                'email' => 'j.lukasa@sig-ceeac.org', 'iso' => 'CD', 'org' => 'IGC',
                'role' => 'contributor', 'title' => 'Ingénieur SIG — Eau & Assainissement',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Léontine', 'last' => 'Ateba Essomba',
                'email' => 'l.ateba@sig-ceeac.org', 'iso' => 'CM', 'org' => 'CRH-CM',
                'role' => 'contributor', 'title' => 'Chargée d\'études hydrologie',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Sylvie', 'last' => 'Mahamat Nour',
                'email' => 's.mahamat@sig-ceeac.org', 'iso' => 'TD', 'org' => 'ME-TD',
                'role' => 'contributor', 'title' => 'Cartographe — Bassin du Lac Tchad',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Ange-Félicité', 'last' => 'Nzeka Doungoumbe',
                'email' => 'af.nzeka@sig-ceeac.org', 'iso' => 'CF', 'org' => 'MEFCP',
                'role' => 'contributor', 'title' => 'Géographe RCA',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Martin', 'last' => 'Gomes da Costa',
                'email' => 'm.gomes@sig-ceeac.org', 'iso' => 'ST', 'org' => null,
                'role' => 'contributor', 'title' => 'Technicien SIG — Sao Tomé',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Samson', 'last' => 'Djibrilla Ahmat',
                'email' => 's.djibrilla@sig-ceeac.org', 'iso' => 'TD', 'org' => 'INC-TD',
                'role' => 'contributor', 'title' => 'Cartographe Tchad',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Rebecca', 'last' => 'Uwamahoro Ingabire',
                'email' => 'r.uwamahoro@sig-ceeac.org', 'iso' => 'RW', 'org' => 'RLMUA',
                'role' => 'contributor', 'title' => 'Analyste données spatiales',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Fidèle', 'last' => 'Mboyo Lofinda',
                'email' => 'f.mboyo@sig-ceeac.org', 'iso' => 'CD', 'org' => 'MEDD-RDC',
                'role' => 'contributor', 'title' => 'Analyste Environnement & SIG',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Madeleine', 'last' => 'Sita Ngambo',
                'email' => 'm.sita@sig-ceeac.org', 'iso' => 'CG', 'org' => 'IGN-CG',
                'role' => 'contributor', 'title' => 'Chargée de cartographie',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Patrick', 'last' => 'Obame Ndong',
                'email' => 'p.obame@sig-ceeac.org', 'iso' => 'GA', 'org' => 'DGEF-GA',
                'role' => 'contributor', 'title' => 'Technicien SIG Forêts',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Amina', 'last' => 'Hassan Brahim',
                'email' => 'a.hassan@sig-ceeac.org', 'iso' => 'TD', 'org' => 'ME-TD',
                'role' => 'contributor', 'title' => 'Analyste SIG — Ressources naturelles',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Colette', 'last' => 'Ntumba Kabila',
                'email' => 'c.ntumba@sig-ceeac.org', 'iso' => 'CD', 'org' => 'IGC',
                'role' => 'contributor', 'title' => 'Analyste statistique géospatiale',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Carlos', 'last' => 'Pinto Fernandes',
                'email' => 'c.pinto@sig-ceeac.org', 'iso' => 'AO', 'org' => 'MINAMB',
                'role' => 'contributor', 'title' => 'Engenheiro SIG — Angola',
                'pass' => 'CEEAC@Contrib2026',
            ],
            [
                'first' => 'Gaspard', 'last' => 'Ndayishimiye Bizimana',
                'email' => 'g.ndayishimiye@sig-ceeac.org', 'iso' => 'BI', 'org' => 'IGEBU',
                'role' => 'contributor', 'title' => 'Chargé de projet SIG',
                'pass' => 'CEEAC@Contrib2026',
            ],
            // ── Lecteurs ────────────────────────────────────────────────────
            [
                'first' => 'Annette', 'last' => 'Bongo Reteno',
                'email' => 'a.bongo@sig-ceeac.org', 'iso' => 'GA', 'org' => 'ANPN',
                'role' => 'reader', 'title' => 'Consultante Parcs Nationaux',
                'pass' => 'CEEAC@Reader2026',
            ],
            [
                'first' => 'Chantal', 'last' => 'Mingas Pacheco',
                'email' => 'c.mingas@sig-ceeac.org', 'iso' => 'AO', 'org' => 'MINAMB',
                'role' => 'reader', 'title' => 'Analyste Environnement',
                'pass' => 'CEEAC@Reader2026',
            ],
            [
                'first' => 'Cécile', 'last' => 'Mpassi Ngouala',
                'email' => 'c.mpassi@sig-ceeac.org', 'iso' => 'CG', 'org' => 'MAT-CG',
                'role' => 'reader', 'title' => 'Analyste junior',
                'pass' => 'CEEAC@Reader2026',
            ],
            // ── Partenaires externes ───────────────────────────────────────
            [
                'first' => 'Sophie', 'last' => 'Marchand',
                'email' => 's.marchand@afd.fr', 'iso' => null, 'org' => 'AFD',
                'role' => 'reader', 'title' => 'Chargée de programme AFD — Afrique centrale',
                'pass' => 'CEEAC@Reader2026',
            ],
            [
                'first' => 'James', 'last' => 'Okoye Nwachukwu',
                'email' => 'j.okoye@afdb.org', 'iso' => null, 'org' => 'BAD',
                'role' => 'reader', 'title' => 'Analyste infrastructures BAD',
                'pass' => 'CEEAC@Reader2026',
            ],
            [
                'first' => 'Hélène', 'last' => 'Dumont',
                'email' => 'h.dumont@undp.org', 'iso' => 'CM', 'org' => 'PNUD/UNDP',
                'role' => 'reader', 'title' => 'Spécialiste SIG — PNUD Yaoundé',
                'pass' => 'CEEAC@Reader2026',
            ],
        ];

        $roles = Role::pluck('id', 'name');

        foreach ($users as $u) {
            $firstName = $u['first'];
            $lastName  = $u['last'];
            $name      = "{$firstName} {$lastName}";
            $countryId = $u['iso'] ? ($countries[$u['iso']] ?? null) : null;
            $orgId     = $u['org']  ? ($orgs[$u['org']] ?? null) : null;

            $existing = DB::table('users')->where('email', $u['email'])->first();
            if ($existing) continue;

            $userId = DB::table('users')->insertGetId([
                'first_name'        => $firstName,
                'last_name'         => $lastName,
                'name'              => $name,
                'email'             => $u['email'],
                'email_verified_at' => $now,
                'password'          => Hash::make($u['pass']),
                'job_title'         => $u['title'],
                'organisation_id'   => $orgId,
                'country_id'        => $countryId,
                'preferred_language'=> 'fr',
                'is_active'         => true,
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);

            // Assignation du rôle via Spatie (table model_has_roles)
            $roleId = $roles[$u['role']] ?? null;
            if ($roleId) {
                DB::table('model_has_roles')->updateOrInsert(
                    ['model_id' => $userId, 'model_type' => 'App\\Models\\User', 'role_id' => $roleId],
                    ['model_id' => $userId, 'model_type' => 'App\\Models\\User', 'role_id' => $roleId]
                );
            }
        }

        $this->command->info(count($users) . ' utilisateurs créés.');
    }
}

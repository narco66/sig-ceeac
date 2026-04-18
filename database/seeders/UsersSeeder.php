<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\Support\CeeacDemoData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $countryIds = \DB::table('countries')->pluck('id', 'iso2');
        $organisationIds = \DB::table('organisations')->pluck('id', 'acronym');

        $accounts = [
            ['first' => 'Narcisse', 'last' => 'Narcise ODOUA', 'email' => 'n.odoua@sig-ceeac.org', 'role' => 'super-admin', 'iso' => 'CM', 'org' => 'INC', 'title' => 'Responsable technique SIG regional'],
            ['first' => 'Guichard', 'last' => 'Guichard NTSANGOU', 'email' => 'g.ntsangou@sig-ceeac.org', 'role' => 'admin', 'iso' => 'GA', 'org' => 'CNTG', 'title' => 'Directeur des systemes geospatiaux'],
            ['first' => 'Paul', 'last' => 'Nzambi Kiala', 'email' => 'p.nzambi@sig-ceeac.org', 'role' => 'regional-manager', 'iso' => 'CG', 'org' => 'CEEAC', 'title' => 'Coordinateur integration et donnees territoriales'],
            ['first' => 'Alain', 'last' => 'Kabongo Mutombo', 'email' => 'a.kabongo@sig-ceeac.org', 'role' => 'validator', 'iso' => 'CD', 'org' => 'IGC', 'title' => 'Expert validation donnees infrastructure'],
            ['first' => 'Prosper', 'last' => 'Assoumou Nna', 'email' => 'p.assoumou@sig-ceeac.org', 'role' => 'validator', 'iso' => 'GA', 'org' => 'ANPN', 'title' => 'Expert biodiversite et aires protegees'],
            ['first' => 'Theodore', 'last' => 'Eboumbou Mbassi', 'email' => 't.eboumbou@sig-ceeac.org', 'role' => 'validator', 'iso' => 'CM', 'org' => 'MINFOF', 'title' => 'Expert forestier et metadata'],
            ['first' => 'Marie-Claire', 'last' => 'Tsafack Nkoa', 'email' => 'mc.tsafack@sig-ceeac.org', 'role' => 'country-focal', 'iso' => 'CM', 'org' => 'INC', 'title' => 'Point focal national Cameroun'],
            ['first' => 'Patricia', 'last' => 'Itoua Mabiala', 'email' => 'p.itoua@sig-ceeac.org', 'role' => 'country-focal', 'iso' => 'CG', 'org' => 'MAT-CG', 'title' => 'Point focal national Congo'],
            ['first' => 'Joseph', 'last' => 'Lukasa Mwamba', 'email' => 'j.lukasa@sig-ceeac.org', 'role' => 'country-focal', 'iso' => 'CD', 'org' => 'IGC', 'title' => 'Point focal national RDC'],
            ['first' => 'Sylvie', 'last' => 'Mahamat Nour', 'email' => 's.mahamat@sig-ceeac.org', 'role' => 'country-focal', 'iso' => 'TD', 'org' => 'ME-TD', 'title' => 'Point focal national Tchad'],
            ['first' => 'Carlos', 'last' => 'Pinto Fernandes', 'email' => 'c.pinto@sig-ceeac.org', 'role' => 'country-focal', 'iso' => 'AO', 'org' => 'MINAMB', 'title' => 'Point focal national Angola'],
            ['first' => 'Rebecca', 'last' => 'Uwamahoro', 'email' => 'r.uwamahoro@sig-ceeac.org', 'role' => 'country-focal', 'iso' => 'RW', 'org' => 'RLMUA', 'title' => 'Point focal national Rwanda'],
            ['first' => 'Gaspard', 'last' => 'Ndayishimiye Bizimana', 'email' => 'g.ndayishimiye@sig-ceeac.org', 'role' => 'country-focal', 'iso' => 'BI', 'org' => 'IGEBU', 'title' => 'Point focal national Burundi'],
            ['first' => 'Martin', 'last' => 'Gomes da Costa', 'email' => 'm.gomes@sig-ceeac.org', 'role' => 'country-focal', 'iso' => 'ST', 'org' => 'INEC-ST', 'title' => 'Point focal national Sao Tome-et-Principe'],
            ['first' => 'Dominique', 'last' => 'Nguema Mikolo', 'email' => 'd.nguema@sig-ceeac.org', 'role' => 'country-focal', 'iso' => 'GQ', 'org' => 'MPMA-GQ', 'title' => 'Point focal national Guinee equatoriale'],
            ['first' => 'Ange-Felicite', 'last' => 'Nzeka Doungoumbe', 'email' => 'af.nzeka@sig-ceeac.org', 'role' => 'country-focal', 'iso' => 'CF', 'org' => 'MEFCP', 'title' => 'Point focal national RCA'],
            ['first' => 'Fidele', 'last' => 'Mboyo Lofinda', 'email' => 'f.mboyo@sig-ceeac.org', 'role' => 'contributor', 'iso' => 'CD', 'org' => 'MEDD-RDC', 'title' => 'Analyste environnement et SIG'],
            ['first' => 'Colette', 'last' => 'Ntumba Kabila', 'email' => 'c.ntumba@sig-ceeac.org', 'role' => 'analyst', 'iso' => 'CD', 'org' => 'IGC', 'title' => 'Analyste statistique geospatiale'],
            ['first' => 'Patrick', 'last' => 'Obame Ndong', 'email' => 'p.obame@sig-ceeac.org', 'role' => 'operator', 'iso' => 'GA', 'org' => 'DGEF-GA', 'title' => 'Operateur de saisie forestiere'],
            ['first' => 'Amina', 'last' => 'Hassan Brahim', 'email' => 'a.hassan@sig-ceeac.org', 'role' => 'operator', 'iso' => 'TD', 'org' => 'ABLT-TD', 'title' => 'Operatrice donnees bassin du Lac Tchad'],
            ['first' => 'Samson', 'last' => 'Djibrilla Ahmat', 'email' => 's.djibrilla@sig-ceeac.org', 'role' => 'contributor', 'iso' => 'TD', 'org' => 'INC-TD', 'title' => 'Cartographe regional'],
            ['first' => 'Leontine', 'last' => 'Ateba Essomba', 'email' => 'l.ateba@sig-ceeac.org', 'role' => 'analyst', 'iso' => 'CM', 'org' => 'CRH-CM', 'title' => 'Hydrologue et analyste spatiale'],
            ['first' => 'Isabelle', 'last' => 'Lubamba Nkulu', 'email' => 'i.lubamba@sig-ceeac.org', 'role' => 'analyst', 'iso' => 'CD', 'org' => 'ACE', 'title' => 'Analyste risques et climat'],
            ['first' => 'Jean-Pierre', 'last' => 'Mvondo Abessolo', 'email' => 'jp.mvondo@sig-ceeac.org', 'role' => 'regional-manager', 'iso' => 'CM', 'org' => 'MINTP', 'title' => 'Coordinateur infrastructures et corridors'],
            ['first' => 'Annette', 'last' => 'Bongo Reteno', 'email' => 'a.bongo@sig-ceeac.org', 'role' => 'decision-maker', 'iso' => 'GA', 'org' => 'ANPN', 'title' => 'Conseillere nationale biodiversite'],
            ['first' => 'Chantal', 'last' => 'Mingas Pacheco', 'email' => 'c.mingas@sig-ceeac.org', 'role' => 'decision-maker', 'iso' => 'AO', 'org' => 'MINAMB', 'title' => 'Conseillere ministerielle'],
            ['first' => 'Cecile', 'last' => 'Mpassi Ngouala', 'email' => 'c.mpassi@sig-ceeac.org', 'role' => 'reader', 'iso' => 'CG', 'org' => 'MAT-CG', 'title' => 'Chargee de suivi territorial'],
            ['first' => 'Sophie', 'last' => 'Marchand', 'email' => 's.marchand@afd.fr', 'role' => 'observer', 'iso' => null, 'org' => 'AFD', 'title' => 'Chargee de programme infrastructures'],
            ['first' => 'James', 'last' => 'Okoye Nwachukwu', 'email' => 'j.okoye@afdb.org', 'role' => 'observer', 'iso' => null, 'org' => 'BAD', 'title' => 'Analyste transport et integration'],
            ['first' => 'Helene', 'last' => 'Dumont', 'email' => 'h.dumont@undp.org', 'role' => 'observer', 'iso' => 'CM', 'org' => 'PNUD', 'title' => 'Specialiste gouvernance territoriale'],
        ];

        foreach ($accounts as $account) {
            $user = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['first'] . ' ' . $account['last'],
                    'first_name' => $account['first'],
                    'last_name' => $account['last'],
                    'password' => Hash::make(CeeacDemoData::basePassword()),
                    'phone' => fake()->phoneNumber(),
                    'job_title' => $account['title'],
                    'organisation_id' => $organisationIds[$account['org']] ?? null,
                    'country_id' => $account['iso'] ? ($countryIds[$account['iso']] ?? null) : null,
                    'preferred_language' => in_array($account['iso'], ['AO', 'ST'], true) ? 'pt' : 'fr',
                    'is_active' => true,
                    'email_verified_at' => now()->subDays(30),
                    'last_login_at' => now()->subDays(fake()->numberBetween(0, 12)),
                ]
            );

            $role = Role::where('name', $account['role'])->first();
            if ($role) {
                $user->syncRoles([$role]);
            }
        }
    }
}

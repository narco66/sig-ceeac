<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdministrativeUnitsSeeder extends Seeder
{
    public function run(): void
    {
        $now      = now();
        $countries = DB::table('countries')->pluck('id', 'iso2');
        $levels   = DB::table('administrative_levels')
            ->get()
            ->groupBy('country_id');

        // Helper : récupérer le niveau 1 d'un pays
        $getLevel1 = function (string $iso) use ($countries, $levels): ?int {
            $cId = $countries[$iso] ?? null;
            if (! $cId) return null;
            return $levels->get($cId)?->where('level', 1)->first()?->id;
        };

        /*
         * Unités administratives niveau 1 (régions/provinces)
         * Format : [iso, code, name, name_local, lat, lng, area_km2, population]
         */
        $units = [
            // ── CAMEROUN ──────────────────────────────────────────────────
            ['CM', 'CM-CE', 'Centre',       'Centre',       3.8700,  11.5021, 68953,  4167000],
            ['CM', 'CM-LT', 'Littoral',     'Littoral',     3.8634,   9.9256, 20248,  3706000],
            ['CM', 'CM-SU', 'Sud',          'Sud',          2.6730,  12.3576, 47191,  793000],
            ['CM', 'CM-NO', 'Nord',         'Nord',         9.3000,  13.6000, 66090,  2682000],
            ['CM', 'CM-EN', 'Extrême-Nord', 'Extrême-Nord', 10.5000, 14.3500, 34263,  3930000],
            ['CM', 'CM-AD', 'Adamaoua',     'Adamaoua',     6.8000,  12.5000, 63701,  1176000],
            ['CM', 'CM-OU', 'Ouest',        'Ouest',         5.4700,  10.4200, 13892,  1928000],
            ['CM', 'CM-NO', 'Nord-Ouest',   'Nord-Ouest',    6.2000,   9.9500, 17812,  1968000],
            ['CM', 'CM-SO', 'Sud-Ouest',    'Sud-Ouest',     4.9000,   9.3500, 24571,  1456000],
            ['CM', 'CM-ES', 'Est',          'Est',           3.8500,  13.9000, 109011, 907000],

            // ── RDC ───────────────────────────────────────────────────────
            ['CD', 'CD-KN', 'Kinshasa',     'Kinshasa',    -4.3250,  15.3220,  9965, 14342000],
            ['CD', 'CD-KK', 'Kongo Central','Kongo Central',-4.5000, 13.9000, 53920,  4800000],
            ['CD', 'CD-KB', 'Kasaï',        'Kasaï',       -5.8000,  22.1000, 60958,  3400000],
            ['CD', 'CD-KW', 'Kwilu',        'Kwilu',       -4.9000,  18.4000, 78490,  5700000],
            ['CD', 'CD-MN', 'Mai-Ndombe',   'Mai-Ndombe',  -2.1000,  19.1000,122620,  1800000],
            ['CD', 'CD-EQ', 'Équateur',     'Équateur',     1.2000,  23.5000,103902,  2600000],
            ['CD', 'CD-SK', 'Sud-Kivu',     'Sud-Kivu',    -2.5000,  28.3000, 65130,  5400000],
            ['CD', 'CD-NK', 'Nord-Kivu',    'Nord-Kivu',    0.2500,  29.2000, 59483,  7600000],
            ['CD', 'CD-KT', 'Katanga',      'Katanga',     -8.5000,  27.5000,496871, 10400000],
            ['CD', 'CD-OR', 'Orientale',    'Orientale',    2.3000,  25.5000,503239,  8200000],

            // ── GABON ─────────────────────────────────────────────────────
            ['GA', 'GA-ES', 'Estuaire',     'Estuaire',    0.3960,   9.4530, 20740,  891000],
            ['GA', 'GA-HO', 'Haut-Ogooué', 'Haut-Ogooué', -1.6500,  13.9200, 36547,  230000],
            ['GA', 'GA-MO', 'Moyen-Ogooué','Moyen-Ogooué', -0.2500,  10.9800, 18535,  65000],
            ['GA', 'GA-NG', 'Ngounié',      'Ngounié',    -1.6000,  11.1700, 37750,  100000],
            ['GA', 'GA-NY', 'Nyanga',       'Nyanga',     -2.8000,  10.7500, 21285,  53000],
            ['GA', 'GA-OL', 'Ogooué-Lolo',  'Ogooué-Lolo',-0.8500,  12.5000, 25380,  65000],
            ['GA', 'GA-OM', 'Ogooué-Maritime','Ogooué-Maritime',-1.0100,8.6900,22890,  97000],
            ['GA', 'GA-WN', 'Woleu-Ntem',   'Woleu-Ntem',  2.3200,  11.9000, 38465, 155000],
            ['GA', 'GA-OI', 'Ogooué-Ivindo','Ogooué-Ivindo',0.5000,  13.3000, 46075,  65000],

            // ── CONGO ─────────────────────────────────────────────────────
            ['CG', 'CG-BZV', 'Brazzaville', 'Brazzaville', -4.2692, 15.2662,   100, 2388000],
            ['CG', 'CG-PNT', 'Pool',         'Pool',        -3.8500, 15.1000, 33955,  284000],
            ['CG', 'CG-PLT', 'Plateaux',     'Plateaux',    -0.7000, 15.8000, 38400,  227000],
            ['CG', 'CG-CBR', 'Cuvette',      'Cuvette',      0.4000, 16.2000, 74850,  176000],
            ['CG', 'CG-LKU', 'Likouala',     'Likouala',     2.1000, 17.5000, 66044,  153000],
            ['CG', 'CG-SNK', 'Sangha',       'Sangha',       1.6000, 15.2000, 55795,   95000],
            ['CG', 'CG-OGD', 'Lékoumou',     'Lékoumou',    -3.3000, 13.5000, 20950,   85000],
            ['CG', 'CG-NIA', 'Niari',        'Niari',       -3.1000, 12.3000, 25942,  270000],
            ['CG', 'CG-OUE', 'Bouenza',      'Bouenza',     -4.1000, 13.7500, 12268,  332000],

            // ── TCHAD ─────────────────────────────────────────────────────
            ['TD', 'TD-ND',  'N\'Djaména',   'N\'Djaména', 12.1000, 15.0440,   663, 1323000],
            ['TD', 'TD-CH',  'Chari-Baguirmi','Chari-Baguirmi',12.5000,15.2500,21439, 740000],
            ['TD', 'TD-KN',  'Kanem',        'Kanem',      14.5000, 15.3500, 114520,  354000],
            ['TD', 'TD-LC',  'Lac',          'Lac',        13.7000, 14.0000,  22320,  453000],
            ['TD', 'TD-ME',  'Mayo-Kebbi Est','Mayo-Kebbi Est', 9.3000,14.8000,11658, 768000],
            ['TD', 'TD-LR',  'Logone Occidental','Logone Occ.',8.7500,15.8000,8695, 1015000],
            ['TD', 'TD-LO',  'Logone Oriental','Logone Oriental',8.9000,16.3000,28035, 855000],
            ['TD', 'TD-TF',  'Tibesti',      'Tibesti',     21.0000, 17.0000, 227000,  22000],

            // ── RCA ───────────────────────────────────────────────────────
            ['CF', 'CF-BO',  'Bangui',       'Bangui',      4.3610,  18.5550,    67,  889000],
            ['CF', 'CF-BB',  'Bamingui-Bangoran','Bamingui-Bangoran',8.5000,20.7500,58200,56000],
            ['CF', 'CF-KB',  'Kémo',         'Kémo',        5.5000,  19.5000, 17204,  110000],
            ['CF', 'CF-LB',  'Lobaye',       'Lobaye',       4.3500,  17.9500, 19235,  246000],
            ['CF', 'CF-HK',  'Haute-Kotto',  'Haute-Kotto',  7.5000,  23.0000, 86650,  105000],
            ['CF', 'CF-MB',  'Mambéré-Kadéï','Mambéré-Kadéï', 5.4500,15.6000,30203,  259000],

            // ── ANGOLA ────────────────────────────────────────────────────
            ['AO', 'AO-LU', 'Luanda',       'Luanda',      -8.8383, 13.2344,  2418, 8330000],
            ['AO', 'AO-HU', 'Huambo',       'Huambo',     -12.7765, 15.7389, 34274, 2024000],
            ['AO', 'AO-BE', 'Benguela',     'Benguela',   -12.5763, 13.4055, 39827, 2453000],
            ['AO', 'AO-KU', 'Kuanza Norte', 'Kuanza Norte',-9.2987, 14.4530, 24110,  427000],
            ['AO', 'AO-MA', 'Malanje',      'Malanje',    -9.5401, 16.3413, 97602,  986000],
            ['AO', 'AO-CA', 'Cabinda',      'Cabinda',    -5.5500, 12.2000,  7270,  832000],

            // ── GUINÉE ÉQUATORIALE ────────────────────────────────────────
            ['GQ', 'GQ-BN', 'Bioko Norte',  'Bioko Norte',  3.7500,   8.7800,   776,  286000],
            ['GQ', 'GQ-BS', 'Bioko Sud',    'Bioko Sur',    3.3200,   8.6600,  1241,   47000],
            ['GQ', 'GQ-WN', 'Wele-Nzás',   'Wele-Nzas',    1.5200,  11.3000,  5478,  100000],
            ['GQ', 'GQ-CS', 'Centro Sur',   'Centro Sur',   1.4000,  10.4000,  9931,   95000],
            ['GQ', 'GQ-KI', 'Kie-Ntem',     'Kie-Ntem',     2.2000,  10.8000,  3943,  118000],
            ['GQ', 'GQ-LI', 'Litoral',      'Litoral',      1.8800,   9.7000,  6665,  162000],

            // ── BURUNDI ───────────────────────────────────────────────────
            ['BI', 'BI-BB', 'Bubanza',      'Bubanza',     -3.0700,  29.3900,  1099,  449000],
            ['BI', 'BI-BJ', 'Bujumbura',    'Bujumbura',   -3.3820,  29.3600,   400, 1100000],
            ['BI', 'BI-GI', 'Gitega',       'Gitega',      -3.4266,  29.9245,  1979,  798000],
            ['BI', 'BI-NG', 'Ngozi',        'Ngozi',       -2.9100,  29.8300,  1474,  755000],
            ['BI', 'BI-RU', 'Rutana',       'Rutana',      -3.9300,  30.0000,  1900,  374000],

            // ── RWANDA ────────────────────────────────────────────────────
            ['RW', 'RW-KG', 'Kigali',       'Kigali',      -1.9403,  30.0618,   730, 1745000],
            ['RW', 'RW-EA', 'Province de l\'Est','Iburasirazuba',-1.4500,30.5000,19112,2580000],
            ['RW', 'RW-NO', 'Province du Nord','Amajyaruguru',-1.5600,29.7500,4872, 2175000],
            ['RW', 'RW-SO', 'Province du Sud','Amajyepfo',-2.2500,29.6200,5901, 2589000],
            ['RW', 'RW-WE', 'Province de l\'Ouest','Iburengerazuba',-2.1000,29.3000,5765,2777000],

            // ── SAO TOMÉ ──────────────────────────────────────────────────
            ['ST', 'ST-ST', 'São Tomé (Nord)','São Tomé',  0.2600,   6.6130,   726,   171000],
            ['ST', 'ST-ME', 'Mézochi',       'Mézochi',    0.2370,   6.5900,   103,    13000],
            ['ST', 'ST-PA', 'Príncipe',      'Príncipe',   1.6200,   7.4100,   142,     8000],
        ];

        foreach ($units as [$iso, $code, $name, $nameLocal, $lat, $lng, $area, $pop]) {
            $countryId = $countries[$iso] ?? null;
            if (! $countryId) continue;

            $levelId = $levels->get($countryId)?->where('level', 1)->first()?->id;
            if (! $levelId) continue;

            DB::table('administrative_units')->updateOrInsert(
                ['code' => $code],
                [
                    'country_id'      => $countryId,
                    'level_id'        => $levelId,
                    'parent_id'       => null,
                    'name'            => $name,
                    'name_local'      => $nameLocal,
                    'code'            => $code,
                    'pcode'           => $code,
                    'centroid_lat'    => $lat,
                    'centroid_lng'    => $lng,
                    'area_km2'        => $area,
                    'population'      => $pop,
                    'population_year' => 2022,
                    'is_active'       => true,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ]
            );
        }

        $this->command->info(count($units) . ' unités administratives (niveau 1) créées.');
    }
}

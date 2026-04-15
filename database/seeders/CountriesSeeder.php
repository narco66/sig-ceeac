<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountriesSeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            [
                'name' => 'Angola', 'name_en' => 'Angola', 'name_pt' => 'Angola',
                'iso2' => 'AO', 'iso3' => 'AGO', 'phone_code' => '+244',
                'capital' => 'Luanda', 'currency_code' => 'AOA', 'currency_name' => 'Kwanza',
                'official_language' => 'pt', 'area_km2' => 1246700,
                'centroid_lat' => -11.2027, 'centroid_lng' => 17.8739,
                'is_member' => true, 'is_active' => true,
            ],
            [
                'name' => 'Burundi', 'name_en' => 'Burundi',
                'iso2' => 'BI', 'iso3' => 'BDI', 'phone_code' => '+257',
                'capital' => 'Gitega', 'currency_code' => 'BIF', 'currency_name' => 'Franc burundais',
                'official_language' => 'fr', 'area_km2' => 27834,
                'centroid_lat' => -3.3731, 'centroid_lng' => 29.9189,
                'is_member' => true, 'is_active' => true,
            ],
            [
                'name' => 'Cameroun', 'name_en' => 'Cameroon',
                'iso2' => 'CM', 'iso3' => 'CMR', 'phone_code' => '+237',
                'capital' => 'Yaoundé', 'currency_code' => 'XAF', 'currency_name' => 'Franc CFA',
                'official_language' => 'fr', 'area_km2' => 475442,
                'centroid_lat' => 3.8480, 'centroid_lng' => 11.5021,
                'is_member' => true, 'is_active' => true,
            ],
            [
                'name' => 'République Centrafricaine', 'name_en' => 'Central African Republic',
                'iso2' => 'CF', 'iso3' => 'CAF', 'phone_code' => '+236',
                'capital' => 'Bangui', 'currency_code' => 'XAF', 'currency_name' => 'Franc CFA',
                'official_language' => 'fr', 'area_km2' => 622984,
                'centroid_lat' => 6.6111, 'centroid_lng' => 20.9394,
                'is_member' => true, 'is_active' => true,
            ],
            [
                'name' => 'Congo', 'name_en' => 'Republic of the Congo',
                'iso2' => 'CG', 'iso3' => 'COG', 'phone_code' => '+242',
                'capital' => 'Brazzaville', 'currency_code' => 'XAF', 'currency_name' => 'Franc CFA',
                'official_language' => 'fr', 'area_km2' => 342000,
                'centroid_lat' => -0.2280, 'centroid_lng' => 15.8277,
                'is_member' => true, 'is_active' => true,
            ],
            [
                'name' => 'République Démocratique du Congo', 'name_en' => 'Democratic Republic of the Congo',
                'iso2' => 'CD', 'iso3' => 'COD', 'phone_code' => '+243',
                'capital' => 'Kinshasa', 'currency_code' => 'CDF', 'currency_name' => 'Franc congolais',
                'official_language' => 'fr', 'area_km2' => 2344858,
                'centroid_lat' => -4.0383, 'centroid_lng' => 21.7587,
                'is_member' => true, 'is_active' => true,
            ],
            [
                'name' => 'Gabon', 'name_en' => 'Gabon',
                'iso2' => 'GA', 'iso3' => 'GAB', 'phone_code' => '+241',
                'capital' => 'Libreville', 'currency_code' => 'XAF', 'currency_name' => 'Franc CFA',
                'official_language' => 'fr', 'area_km2' => 267668,
                'centroid_lat' => -0.8037, 'centroid_lng' => 11.6094,
                'is_member' => true, 'is_active' => true,
            ],
            [
                'name' => 'Guinée Équatoriale', 'name_en' => 'Equatorial Guinea',
                'iso2' => 'GQ', 'iso3' => 'GNQ', 'phone_code' => '+240',
                'capital' => 'Malabo', 'currency_code' => 'XAF', 'currency_name' => 'Franc CFA',
                'official_language' => 'es', 'area_km2' => 28051,
                'centroid_lat' => 1.6508, 'centroid_lng' => 10.2679,
                'is_member' => true, 'is_active' => true,
            ],
            [
                'name' => 'Rwanda', 'name_en' => 'Rwanda',
                'iso2' => 'RW', 'iso3' => 'RWA', 'phone_code' => '+250',
                'capital' => 'Kigali', 'currency_code' => 'RWF', 'currency_name' => 'Franc rwandais',
                'official_language' => 'fr', 'area_km2' => 26338,
                'centroid_lat' => -1.9403, 'centroid_lng' => 29.8739,
                'is_member' => true, 'is_active' => true,
            ],
            [
                'name' => 'Sao Tomé-et-Príncipe', 'name_en' => 'Sao Tome and Principe', 'name_pt' => 'São Tomé e Príncipe',
                'iso2' => 'ST', 'iso3' => 'STP', 'phone_code' => '+239',
                'capital' => 'São Tomé', 'currency_code' => 'STN', 'currency_name' => 'Dobra',
                'official_language' => 'pt', 'area_km2' => 964,
                'centroid_lat' => 0.1864, 'centroid_lng' => 6.6131,
                'is_member' => true, 'is_active' => true,
            ],
            [
                'name' => 'Tchad', 'name_en' => 'Chad',
                'iso2' => 'TD', 'iso3' => 'TCD', 'phone_code' => '+235',
                'capital' => "N'Djaména", 'currency_code' => 'XAF', 'currency_name' => 'Franc CFA',
                'official_language' => 'fr', 'area_km2' => 1284000,
                'centroid_lat' => 15.4542, 'centroid_lng' => 18.7322,
                'is_member' => true, 'is_active' => true,
            ],
        ];

        foreach ($countries as $data) {
            DB::table('countries')->updateOrInsert(
                ['iso2' => $data['iso2']],
                array_merge($data, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }

        $this->command->info('11 pays membres de la CEEAC insérés.');
    }
}

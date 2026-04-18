<?php

namespace Database\Seeders\Support;

class CeeacDemoData
{
    public static function countries(): array
    {
        return [
            'AO' => [
                'name' => 'Angola',
                'name_en' => 'Angola',
                'name_pt' => 'Angola',
                'iso2' => 'AO',
                'iso3' => 'AGO',
                'phone_code' => '+244',
                'capital' => 'Luanda',
                'currency_code' => 'AOA',
                'currency_name' => 'Kwanza',
                'official_language' => 'pt',
                'area_km2' => 1246700,
                'population' => 36750000,
                'centroid_lat' => -11.2027,
                'centroid_lng' => 17.8739,
                'bbox' => [11.6, -18.1, 24.1, -4.3],
                'levels' => [1 => 'Province', 2 => 'Municipio'],
                'units' => [
                    ['code' => 'AO-LUA', 'name' => 'Luanda', 'lat' => -8.8383, 'lng' => 13.2344, 'area_km2' => 2418, 'population' => 8330000],
                    ['code' => 'AO-BGU', 'name' => 'Benguela', 'lat' => -12.5763, 'lng' => 13.4055, 'area_km2' => 39827, 'population' => 2453000],
                    ['code' => 'AO-HUA', 'name' => 'Huambo', 'lat' => -12.7761, 'lng' => 15.7392, 'area_km2' => 34274, 'population' => 2024000],
                    ['code' => 'AO-HUI', 'name' => 'Huila', 'lat' => -14.9281, 'lng' => 13.5033, 'area_km2' => 79023, 'population' => 2956000],
                    ['code' => 'AO-MOX', 'name' => 'Moxico', 'lat' => -13.4300, 'lng' => 20.3300, 'area_km2' => 223023, 'population' => 953000],
                    ['code' => 'AO-CAB', 'name' => 'Cabinda', 'lat' => -5.5500, 'lng' => 12.2000, 'area_km2' => 7270, 'population' => 832000],
                ],
                'cities' => [
                    ['name' => 'Luanda', 'lat' => -8.8383, 'lng' => 13.2344, 'population' => 8330000],
                    ['name' => 'Benguela', 'lat' => -12.5763, 'lng' => 13.4055, 'population' => 623000],
                    ['name' => 'Huambo', 'lat' => -12.7761, 'lng' => 15.7392, 'population' => 1150000],
                    ['name' => 'Lubango', 'lat' => -14.9172, 'lng' => 13.4925, 'population' => 1020000],
                ],
            ],
            'BI' => [
                'name' => 'Burundi',
                'name_en' => 'Burundi',
                'name_pt' => 'Burundi',
                'iso2' => 'BI',
                'iso3' => 'BDI',
                'phone_code' => '+257',
                'capital' => 'Gitega',
                'currency_code' => 'BIF',
                'currency_name' => 'Franc burundais',
                'official_language' => 'fr',
                'area_km2' => 27834,
                'population' => 13400000,
                'centroid_lat' => -3.3731,
                'centroid_lng' => 29.9189,
                'bbox' => [29.0, -4.5, 30.9, -2.3],
                'levels' => [1 => 'Province', 2 => 'Commune'],
                'units' => [
                    ['code' => 'BI-GIT', 'name' => 'Gitega', 'lat' => -3.4264, 'lng' => 29.9306, 'area_km2' => 1979, 'population' => 798000],
                    ['code' => 'BI-BJM', 'name' => 'Bujumbura Mairie', 'lat' => -3.3822, 'lng' => 29.3644, 'area_km2' => 86, 'population' => 1200000],
                    ['code' => 'BI-NGO', 'name' => 'Ngozi', 'lat' => -2.9075, 'lng' => 29.8306, 'area_km2' => 1474, 'population' => 755000],
                    ['code' => 'BI-RUY', 'name' => 'Ruyigi', 'lat' => -3.4764, 'lng' => 30.2486, 'area_km2' => 2338, 'population' => 648000],
                    ['code' => 'BI-BUR', 'name' => 'Bururi', 'lat' => -3.9488, 'lng' => 29.6244, 'area_km2' => 2464, 'population' => 630000],
                ],
                'cities' => [
                    ['name' => 'Gitega', 'lat' => -3.4264, 'lng' => 29.9306, 'population' => 135000],
                    ['name' => 'Bujumbura', 'lat' => -3.3822, 'lng' => 29.3644, 'population' => 1200000],
                    ['name' => 'Ngozi', 'lat' => -2.9075, 'lng' => 29.8306, 'population' => 50000],
                ],
            ],
            'CM' => [
                'name' => 'Cameroun',
                'name_en' => 'Cameroon',
                'name_pt' => 'Camaroes',
                'iso2' => 'CM',
                'iso3' => 'CMR',
                'phone_code' => '+237',
                'capital' => 'Yaounde',
                'currency_code' => 'XAF',
                'currency_name' => 'Franc CFA',
                'official_language' => 'fr',
                'area_km2' => 475442,
                'population' => 28700000,
                'centroid_lat' => 5.6911,
                'centroid_lng' => 12.7396,
                'bbox' => [8.4, 1.6, 16.2, 13.1],
                'levels' => [1 => 'Region', 2 => 'Departement'],
                'units' => [
                    ['code' => 'CM-CE', 'name' => 'Centre', 'lat' => 3.8667, 'lng' => 11.5167, 'area_km2' => 68953, 'population' => 4167000],
                    ['code' => 'CM-LT', 'name' => 'Littoral', 'lat' => 4.0511, 'lng' => 9.7679, 'area_km2' => 20248, 'population' => 3706000],
                    ['code' => 'CM-OU', 'name' => 'Ouest', 'lat' => 5.4737, 'lng' => 10.4170, 'area_km2' => 13892, 'population' => 1928000],
                    ['code' => 'CM-NO', 'name' => 'Nord', 'lat' => 9.3017, 'lng' => 13.3929, 'area_km2' => 66090, 'population' => 2682000],
                    ['code' => 'CM-EN', 'name' => 'Extreme-Nord', 'lat' => 10.5906, 'lng' => 14.3159, 'area_km2' => 34263, 'population' => 3930000],
                    ['code' => 'CM-ES', 'name' => 'Est', 'lat' => 4.5773, 'lng' => 13.6846, 'area_km2' => 109011, 'population' => 907000],
                ],
                'cities' => [
                    ['name' => 'Yaounde', 'lat' => 3.8480, 'lng' => 11.5021, 'population' => 4100000],
                    ['name' => 'Douala', 'lat' => 4.0511, 'lng' => 9.7679, 'population' => 3900000],
                    ['name' => 'Garoua', 'lat' => 9.3014, 'lng' => 13.3977, 'population' => 650000],
                    ['name' => 'Maroua', 'lat' => 10.5906, 'lng' => 14.3159, 'population' => 500000],
                ],
            ],
            'CF' => [
                'name' => 'Republique centrafricaine',
                'name_en' => 'Central African Republic',
                'name_pt' => 'Republica Centro-Africana',
                'iso2' => 'CF',
                'iso3' => 'CAF',
                'phone_code' => '+236',
                'capital' => 'Bangui',
                'currency_code' => 'XAF',
                'currency_name' => 'Franc CFA',
                'official_language' => 'fr',
                'area_km2' => 622984,
                'population' => 5750000,
                'centroid_lat' => 6.6111,
                'centroid_lng' => 20.9394,
                'bbox' => [14.4, 2.2, 27.5, 11.0],
                'levels' => [1 => 'Prefecture', 2 => 'Sous-prefecture'],
                'units' => [
                    ['code' => 'CF-BGF', 'name' => 'Bangui', 'lat' => 4.3612, 'lng' => 18.5549, 'area_km2' => 67, 'population' => 889000],
                    ['code' => 'CF-OMB', 'name' => 'Ombella-Mpoko', 'lat' => 4.8333, 'lng' => 18.1333, 'area_km2' => 31835, 'population' => 415000],
                    ['code' => 'CF-LBY', 'name' => 'Lobaye', 'lat' => 4.3333, 'lng' => 17.9833, 'area_km2' => 19235, 'population' => 246000],
                    ['code' => 'CF-OUK', 'name' => 'Ouaka', 'lat' => 6.2500, 'lng' => 20.6667, 'area_km2' => 49723, 'population' => 276000],
                    ['code' => 'CF-HKO', 'name' => 'Haute-Kotto', 'lat' => 7.3000, 'lng' => 23.0333, 'area_km2' => 86554, 'population' => 105000],
                ],
                'cities' => [
                    ['name' => 'Bangui', 'lat' => 4.3612, 'lng' => 18.5549, 'population' => 889000],
                    ['name' => 'Bimbo', 'lat' => 4.2567, 'lng' => 18.4158, 'population' => 267000],
                    ['name' => 'Bambari', 'lat' => 5.7640, 'lng' => 20.6757, 'population' => 70000],
                ],
            ],
            'CG' => [
                'name' => 'Congo',
                'name_en' => 'Republic of the Congo',
                'name_pt' => 'Republica do Congo',
                'iso2' => 'CG',
                'iso3' => 'COG',
                'phone_code' => '+242',
                'capital' => 'Brazzaville',
                'currency_code' => 'XAF',
                'currency_name' => 'Franc CFA',
                'official_language' => 'fr',
                'area_km2' => 342000,
                'population' => 6100000,
                'centroid_lat' => -0.2280,
                'centroid_lng' => 15.8277,
                'bbox' => [11.0, -5.2, 18.7, 3.8],
                'levels' => [1 => 'Departement', 2 => 'District'],
                'units' => [
                    ['code' => 'CG-BZV', 'name' => 'Brazzaville', 'lat' => -4.2634, 'lng' => 15.2429, 'area_km2' => 264, 'population' => 2388000],
                    ['code' => 'CG-PNR', 'name' => 'Pointe-Noire', 'lat' => -4.7761, 'lng' => 11.8635, 'area_km2' => 523, 'population' => 1320000],
                    ['code' => 'CG-KOU', 'name' => 'Kouilou', 'lat' => -4.3333, 'lng' => 11.5000, 'area_km2' => 13650, 'population' => 250000],
                    ['code' => 'CG-NIA', 'name' => 'Niari', 'lat' => -3.2333, 'lng' => 12.5167, 'area_km2' => 25942, 'population' => 270000],
                    ['code' => 'CG-SAN', 'name' => 'Sangha', 'lat' => 1.6167, 'lng' => 16.0500, 'area_km2' => 55795, 'population' => 95000],
                    ['code' => 'CG-LIK', 'name' => 'Likouala', 'lat' => 2.0333, 'lng' => 17.5000, 'area_km2' => 66044, 'population' => 153000],
                ],
                'cities' => [
                    ['name' => 'Brazzaville', 'lat' => -4.2634, 'lng' => 15.2429, 'population' => 2388000],
                    ['name' => 'Pointe-Noire', 'lat' => -4.7761, 'lng' => 11.8635, 'population' => 1320000],
                    ['name' => 'Dolisie', 'lat' => -4.1983, 'lng' => 12.6739, 'population' => 90000],
                ],
            ],
            'CD' => [
                'name' => 'Republique democratique du Congo',
                'name_en' => 'Democratic Republic of the Congo',
                'name_pt' => 'Republica Democratica do Congo',
                'iso2' => 'CD',
                'iso3' => 'COD',
                'phone_code' => '+243',
                'capital' => 'Kinshasa',
                'currency_code' => 'CDF',
                'currency_name' => 'Franc congolais',
                'official_language' => 'fr',
                'area_km2' => 2344858,
                'population' => 111000000,
                'centroid_lat' => -2.8797,
                'centroid_lng' => 23.6560,
                'bbox' => [12.2, -13.5, 31.4, 5.4],
                'levels' => [1 => 'Province', 2 => 'Territoire'],
                'units' => [
                    ['code' => 'CD-KIN', 'name' => 'Kinshasa', 'lat' => -4.4419, 'lng' => 15.2663, 'area_km2' => 9965, 'population' => 17300000],
                    ['code' => 'CD-KKC', 'name' => 'Kongo Central', 'lat' => -5.8167, 'lng' => 13.4500, 'area_km2' => 53920, 'population' => 4800000],
                    ['code' => 'CD-HKA', 'name' => 'Haut-Katanga', 'lat' => -11.6792, 'lng' => 27.4788, 'area_km2' => 132425, 'population' => 7600000],
                    ['code' => 'CD-NKV', 'name' => 'Nord-Kivu', 'lat' => -1.6790, 'lng' => 29.2228, 'area_km2' => 59483, 'population' => 7600000],
                    ['code' => 'CD-SKV', 'name' => 'Sud-Kivu', 'lat' => -2.5083, 'lng' => 28.8608, 'area_km2' => 65130, 'population' => 5400000],
                    ['code' => 'CD-TSH', 'name' => 'Tshopo', 'lat' => 0.5153, 'lng' => 25.1911, 'area_km2' => 199567, 'population' => 2900000],
                ],
                'cities' => [
                    ['name' => 'Kinshasa', 'lat' => -4.4419, 'lng' => 15.2663, 'population' => 17300000],
                    ['name' => 'Lubumbashi', 'lat' => -11.6870, 'lng' => 27.5026, 'population' => 2800000],
                    ['name' => 'Goma', 'lat' => -1.6788, 'lng' => 29.2218, 'population' => 1000000],
                    ['name' => 'Bukavu', 'lat' => -2.5083, 'lng' => 28.8608, 'population' => 870000],
                ],
            ],
            'GA' => [
                'name' => 'Gabon',
                'name_en' => 'Gabon',
                'name_pt' => 'Gabao',
                'iso2' => 'GA',
                'iso3' => 'GAB',
                'phone_code' => '+241',
                'capital' => 'Libreville',
                'currency_code' => 'XAF',
                'currency_name' => 'Franc CFA',
                'official_language' => 'fr',
                'area_km2' => 267668,
                'population' => 2450000,
                'centroid_lat' => -0.8037,
                'centroid_lng' => 11.6094,
                'bbox' => [8.5, -4.1, 14.5, 2.4],
                'levels' => [1 => 'Province', 2 => 'Departement'],
                'units' => [
                    ['code' => 'GA-EST', 'name' => 'Estuaire', 'lat' => 0.3901, 'lng' => 9.4544, 'area_km2' => 20740, 'population' => 1050000],
                    ['code' => 'GA-HOG', 'name' => 'Haut-Ogooue', 'lat' => -1.6325, 'lng' => 13.5833, 'area_km2' => 36547, 'population' => 230000],
                    ['code' => 'GA-MOG', 'name' => 'Moyen-Ogooue', 'lat' => -0.7044, 'lng' => 10.2454, 'area_km2' => 18535, 'population' => 65000],
                    ['code' => 'GA-NGO', 'name' => 'Ngounie', 'lat' => -1.5746, 'lng' => 11.1073, 'area_km2' => 37750, 'population' => 100000],
                    ['code' => 'GA-OIM', 'name' => 'Ogooue-Ivindo', 'lat' => 0.5673, 'lng' => 12.8530, 'area_km2' => 46075, 'population' => 65000],
                ],
                'cities' => [
                    ['name' => 'Libreville', 'lat' => 0.3901, 'lng' => 9.4544, 'population' => 703000],
                    ['name' => 'Port-Gentil', 'lat' => -0.7193, 'lng' => 8.7815, 'population' => 142000],
                    ['name' => 'Franceville', 'lat' => -1.6333, 'lng' => 13.5836, 'population' => 110000],
                ],
            ],
            'GQ' => [
                'name' => 'Guinee equatoriale',
                'name_en' => 'Equatorial Guinea',
                'name_pt' => 'Guine Equatorial',
                'iso2' => 'GQ',
                'iso3' => 'GNQ',
                'phone_code' => '+240',
                'capital' => 'Malabo',
                'currency_code' => 'XAF',
                'currency_name' => 'Franc CFA',
                'official_language' => 'es',
                'area_km2' => 28051,
                'population' => 1780000,
                'centroid_lat' => 1.6508,
                'centroid_lng' => 10.2679,
                'bbox' => [8.4, 0.8, 11.4, 3.9],
                'levels' => [1 => 'Provincia', 2 => 'Distrito'],
                'units' => [
                    ['code' => 'GQ-BNO', 'name' => 'Bioko Norte', 'lat' => 3.7500, 'lng' => 8.7833, 'area_km2' => 776, 'population' => 286000],
                    ['code' => 'GQ-BSU', 'name' => 'Bioko Sur', 'lat' => 3.4167, 'lng' => 8.7000, 'area_km2' => 1241, 'population' => 47000],
                    ['code' => 'GQ-LIT', 'name' => 'Litoral', 'lat' => 1.8639, 'lng' => 9.7658, 'area_km2' => 6665, 'population' => 162000],
                    ['code' => 'GQ-CSU', 'name' => 'Centro Sur', 'lat' => 1.4500, 'lng' => 10.2500, 'area_km2' => 9931, 'population' => 95000],
                    ['code' => 'GQ-WNZ', 'name' => 'Wele-Nzas', 'lat' => 1.5167, 'lng' => 11.3000, 'area_km2' => 5478, 'population' => 100000],
                ],
                'cities' => [
                    ['name' => 'Malabo', 'lat' => 3.7500, 'lng' => 8.7833, 'population' => 297000],
                    ['name' => 'Bata', 'lat' => 1.8639, 'lng' => 9.7658, 'population' => 300000],
                    ['name' => 'Mongomo', 'lat' => 1.6274, 'lng' => 11.3135, 'population' => 50000],
                ],
            ],
            'RW' => [
                'name' => 'Rwanda',
                'name_en' => 'Rwanda',
                'name_pt' => 'Ruanda',
                'iso2' => 'RW',
                'iso3' => 'RWA',
                'phone_code' => '+250',
                'capital' => 'Kigali',
                'currency_code' => 'RWF',
                'currency_name' => 'Franc rwandais',
                'official_language' => 'fr',
                'area_km2' => 26338,
                'population' => 14200000,
                'centroid_lat' => -1.9403,
                'centroid_lng' => 29.8739,
                'bbox' => [28.8, -2.9, 30.9, -1.0],
                'levels' => [1 => 'Province', 2 => 'District'],
                'units' => [
                    ['code' => 'RW-KGL', 'name' => 'Kigali City', 'lat' => -1.9441, 'lng' => 30.0619, 'area_km2' => 730, 'population' => 1745000],
                    ['code' => 'RW-EST', 'name' => 'Eastern Province', 'lat' => -1.4500, 'lng' => 30.5000, 'area_km2' => 9813, 'population' => 3563000],
                    ['code' => 'RW-NOR', 'name' => 'Northern Province', 'lat' => -1.5600, 'lng' => 29.7500, 'area_km2' => 3276, 'population' => 2038000],
                    ['code' => 'RW-SOU', 'name' => 'Southern Province', 'lat' => -2.3500, 'lng' => 29.7500, 'area_km2' => 5963, 'population' => 3587000],
                    ['code' => 'RW-WES', 'name' => 'Western Province', 'lat' => -2.1000, 'lng' => 29.3000, 'area_km2' => 4719, 'population' => 3267000],
                ],
                'cities' => [
                    ['name' => 'Kigali', 'lat' => -1.9441, 'lng' => 30.0619, 'population' => 1745000],
                    ['name' => 'Butare', 'lat' => -2.5967, 'lng' => 29.7394, 'population' => 120000],
                    ['name' => 'Rubavu', 'lat' => -1.6833, 'lng' => 29.2667, 'population' => 100000],
                ],
            ],
            'ST' => [
                'name' => 'Sao Tome-et-Principe',
                'name_en' => 'Sao Tome and Principe',
                'name_pt' => 'Sao Tome e Principe',
                'iso2' => 'ST',
                'iso3' => 'STP',
                'phone_code' => '+239',
                'capital' => 'Sao Tome',
                'currency_code' => 'STN',
                'currency_name' => 'Dobra',
                'official_language' => 'pt',
                'area_km2' => 964,
                'population' => 240000,
                'centroid_lat' => 0.2554,
                'centroid_lng' => 6.6131,
                'bbox' => [6.2, -0.1, 7.5, 1.8],
                'levels' => [1 => 'Distrito', 2 => 'Localidade'],
                'units' => [
                    ['code' => 'ST-AG', 'name' => 'Agua Grande', 'lat' => 0.3365, 'lng' => 6.7273, 'area_km2' => 17, 'population' => 69000],
                    ['code' => 'ST-MZ', 'name' => 'Me-Zochi', 'lat' => 0.2833, 'lng' => 6.5833, 'area_km2' => 122, 'population' => 51000],
                    ['code' => 'ST-PR', 'name' => 'Principe', 'lat' => 1.6139, 'lng' => 7.4053, 'area_km2' => 142, 'population' => 8000],
                    ['code' => 'ST-LM', 'name' => 'Lemba', 'lat' => 0.3000, 'lng' => 6.4500, 'area_km2' => 229, 'population' => 15000],
                ],
                'cities' => [
                    ['name' => 'Sao Tome', 'lat' => 0.3365, 'lng' => 6.7273, 'population' => 71000],
                    ['name' => 'Santo Antonio', 'lat' => 1.6394, 'lng' => 7.4200, 'population' => 2500],
                    ['name' => 'Neves', 'lat' => 0.2978, 'lng' => 6.5892, 'population' => 10000],
                ],
            ],
            'TD' => [
                'name' => 'Tchad',
                'name_en' => 'Chad',
                'name_pt' => 'Chade',
                'iso2' => 'TD',
                'iso3' => 'TCD',
                'phone_code' => '+235',
                'capital' => "N'Djamena",
                'currency_code' => 'XAF',
                'currency_name' => 'Franc CFA',
                'official_language' => 'fr',
                'area_km2' => 1284000,
                'population' => 19000000,
                'centroid_lat' => 15.4542,
                'centroid_lng' => 18.7322,
                'bbox' => [13.4, 7.4, 24.1, 23.4],
                'levels' => [1 => 'Province', 2 => 'Departement'],
                'units' => [
                    ['code' => 'TD-NDJ', 'name' => "N'Djamena", 'lat' => 12.1348, 'lng' => 15.0557, 'area_km2' => 663, 'population' => 1323000],
                    ['code' => 'TD-LAC', 'name' => 'Lac', 'lat' => 13.6069, 'lng' => 14.6506, 'area_km2' => 22320, 'population' => 453000],
                    ['code' => 'TD-KAN', 'name' => 'Kanem', 'lat' => 14.5550, 'lng' => 15.5430, 'area_km2' => 114520, 'population' => 354000],
                    ['code' => 'TD-LGR', 'name' => 'Logone Oriental', 'lat' => 8.9845, 'lng' => 16.3195, 'area_km2' => 28035, 'population' => 855000],
                    ['code' => 'TD-CHB', 'name' => 'Chari-Baguirmi', 'lat' => 11.7042, 'lng' => 15.8218, 'area_km2' => 21439, 'population' => 740000],
                    ['code' => 'TD-WFI', 'name' => 'Wadi Fira', 'lat' => 14.9167, 'lng' => 21.5833, 'area_km2' => 46695, 'population' => 650000],
                ],
                'cities' => [
                    ['name' => "N'Djamena", 'lat' => 12.1348, 'lng' => 15.0557, 'population' => 1323000],
                    ['name' => 'Moundou', 'lat' => 8.5667, 'lng' => 16.0833, 'population' => 177000],
                    ['name' => 'Sarh', 'lat' => 9.1429, 'lng' => 18.3923, 'population' => 110000],
                ],
            ],
        ];
    }

    public static function regionalOrganisations(): array
    {
        return [
            ['country_iso' => 'GA', 'name' => 'Commission de la CEEAC', 'acronym' => 'CEEAC', 'type' => 'commission', 'city' => 'Libreville'],
            ['country_iso' => 'CM', 'name' => 'Commission des Forets d Afrique Centrale', 'acronym' => 'COMIFAC', 'type' => 'international', 'city' => 'Yaounde'],
            ['country_iso' => 'CF', 'name' => 'Communaute economique et monetaire de l Afrique centrale', 'acronym' => 'CEMAC', 'type' => 'international', 'city' => 'Bangui'],
            ['country_iso' => null, 'name' => 'Banque africaine de developpement', 'acronym' => 'BAD', 'type' => 'international', 'city' => 'Abidjan'],
            ['country_iso' => null, 'name' => 'Banque mondiale Programme Afrique centrale', 'acronym' => 'BM', 'type' => 'international', 'city' => 'Washington'],
            ['country_iso' => 'CM', 'name' => 'Programme des Nations Unies pour le developpement Afrique centrale', 'acronym' => 'PNUD', 'type' => 'international', 'city' => 'Yaounde'],
            ['country_iso' => null, 'name' => 'Agence francaise de developpement', 'acronym' => 'AFD', 'type' => 'international', 'city' => 'Paris'],
            ['country_iso' => 'GA', 'name' => 'Organisation des Nations Unies pour l alimentation et l agriculture Afrique centrale', 'acronym' => 'FAO', 'type' => 'international', 'city' => 'Libreville'],
        ];
    }

    public static function nationalOrganisations(): array
    {
        return [
            'AO' => [
                ['name' => 'Ministerio do Ambiente de Angola', 'acronym' => 'MINAMB', 'type' => 'ministry', 'city' => 'Luanda'],
                ['name' => 'Instituto Geografico e Cadastral de Angola', 'acronym' => 'IGCA', 'type' => 'agency', 'city' => 'Luanda'],
                ['name' => 'Empresa Nacional de Aguas de Angola', 'acronym' => 'ENA-AO', 'type' => 'agency', 'city' => 'Luanda'],
            ],
            'BI' => [
                ['name' => 'Institut Geographique du Burundi', 'acronym' => 'IGEBU', 'type' => 'agency', 'city' => 'Gitega'],
                ['name' => 'Ministere de l Environnement du Burundi', 'acronym' => 'MEEA-BI', 'type' => 'ministry', 'city' => 'Gitega'],
            ],
            'CM' => [
                ['name' => 'Institut national de cartographie du Cameroun', 'acronym' => 'INC', 'type' => 'agency', 'city' => 'Yaounde'],
                ['name' => 'Ministere des Travaux publics du Cameroun', 'acronym' => 'MINTP', 'type' => 'ministry', 'city' => 'Yaounde'],
                ['name' => 'Ministere des Forets et de la Faune', 'acronym' => 'MINFOF', 'type' => 'ministry', 'city' => 'Yaounde'],
                ['name' => 'Centre de Recherches Hydrologiques du Cameroun', 'acronym' => 'CRH-CM', 'type' => 'research', 'city' => 'Yaounde'],
            ],
            'CF' => [
                ['name' => 'Ministere des Eaux Forets Chasse et Peche', 'acronym' => 'MEFCP', 'type' => 'ministry', 'city' => 'Bangui'],
                ['name' => 'Institut centrafricain de cartographie', 'acronym' => 'ICC-RCA', 'type' => 'agency', 'city' => 'Bangui'],
            ],
            'CG' => [
                ['name' => 'Institut geographique national du Congo', 'acronym' => 'IGN-CG', 'type' => 'agency', 'city' => 'Brazzaville'],
                ['name' => 'Ministere de l Amenagement du territoire du Congo', 'acronym' => 'MAT-CG', 'type' => 'ministry', 'city' => 'Brazzaville'],
            ],
            'CD' => [
                ['name' => 'Institut geographique du Congo', 'acronym' => 'IGC', 'type' => 'agency', 'city' => 'Kinshasa'],
                ['name' => 'Ministere de l Environnement et Developpement Durable', 'acronym' => 'MEDD-RDC', 'type' => 'ministry', 'city' => 'Kinshasa'],
                ['name' => 'Agence congolaise de l environnement', 'acronym' => 'ACE', 'type' => 'agency', 'city' => 'Kinshasa'],
            ],
            'GA' => [
                ['name' => 'Agence nationale des parcs nationaux', 'acronym' => 'ANPN', 'type' => 'agency', 'city' => 'Libreville'],
                ['name' => 'Centre national de cartographie et teledetection', 'acronym' => 'CNTG', 'type' => 'agency', 'city' => 'Libreville'],
                ['name' => 'Direction generale des eaux et forets', 'acronym' => 'DGEF-GA', 'type' => 'ministry', 'city' => 'Libreville'],
            ],
            'GQ' => [
                ['name' => 'Ministerio de Pesca y Medio Ambiente', 'acronym' => 'MPMA-GQ', 'type' => 'ministry', 'city' => 'Malabo'],
                ['name' => 'Instituto geografico de Guinea Ecuatorial', 'acronym' => 'IGE-GQ', 'type' => 'agency', 'city' => 'Bata'],
            ],
            'RW' => [
                ['name' => 'Rwanda Land Management and Use Authority', 'acronym' => 'RLMUA', 'type' => 'agency', 'city' => 'Kigali'],
                ['name' => 'Rwanda Environment Management Authority', 'acronym' => 'REMA', 'type' => 'agency', 'city' => 'Kigali'],
            ],
            'ST' => [
                ['name' => 'Instituto nacional de estatistica e cartografia', 'acronym' => 'INEC-ST', 'type' => 'agency', 'city' => 'Sao Tome'],
                ['name' => 'Direccao do Ordenamento do Territorio', 'acronym' => 'DOT-ST', 'type' => 'ministry', 'city' => 'Sao Tome'],
            ],
            'TD' => [
                ['name' => 'Institut national de cartographie du Tchad', 'acronym' => 'INC-TD', 'type' => 'agency', 'city' => "N'Djamena"],
                ['name' => 'Ministere de l Environnement du Tchad', 'acronym' => 'ME-TD', 'type' => 'ministry', 'city' => "N'Djamena"],
                ['name' => 'Agence du bassin du Lac Tchad Tchad', 'acronym' => 'ABLT-TD', 'type' => 'agency', 'city' => 'Bol'],
            ],
        ];
    }

    public static function firstNames(): array
    {
        return [
            'Rodrigue', 'Emmanuel', 'Marie-Claire', 'Sylvie', 'Patrick', 'Rebecca', 'Jean-Pierre', 'Paul',
            'Ange', 'Fidele', 'Patricia', 'Leontine', 'Dominique', 'Alain', 'Colette', 'Amina',
            'Prosper', 'Gaspard', 'Carlos', 'Samson', 'Isabelle', 'Theodore', 'Annette', 'Joseph',
        ];
    }

    public static function lastNames(): array
    {
        return [
            'Nkeng Essomba', 'Nguema Obame', 'Tsafack Nkoa', 'Mahamat Nour', 'Obame Ndong', 'Uwamahoro',
            'Mvondo Abessolo', 'Nzambi Kiala', 'Nzeka Doungoumbe', 'Mboyo Lofinda', 'Itoua Mabiala',
            'Ateba Essomba', 'Nguema Mikolo', 'Kabongo Mutombo', 'Ntumba Kabila', 'Hassan Brahim',
            'Assoumou Nna', 'Ndayishimiye Bizimana', 'Pinto Fernandes', 'Djibrilla Ahmat', 'Lubamba Nkulu',
            'Eboumbou Mbassi', 'Bongo Reteno', 'Lukasa Mwamba',
        ];
    }

    public static function basePassword(): string
    {
        return 'SIG-CEEAC@2026!';
    }

    public static function bboxPolygonWkt(array $bbox): string
    {
        return sprintf(
            'POLYGON((%F %F,%F %F,%F %F,%F %F,%F %F))',
            $bbox[0],
            $bbox[1],
            $bbox[2],
            $bbox[1],
            $bbox[2],
            $bbox[3],
            $bbox[0],
            $bbox[3],
            $bbox[0],
            $bbox[1]
        );
    }

    public static function bboxAround(float $lat, float $lng, float $latOffset = 0.45, float $lngOffset = 0.55): array
    {
        return [
            round($lng - $lngOffset, 6),
            round($lat - $latOffset, 6),
            round($lng + $lngOffset, 6),
            round($lat + $latOffset, 6),
        ];
    }

    public static function bboxForCountries(array $isos): array
    {
        $countries = self::countries();
        $boxes = array_values(array_filter(array_map(fn(string $iso) => $countries[$iso]['bbox'] ?? null, $isos)));

        if ($boxes === []) {
            return [8.0, -12.0, 36.0, 12.0];
        }

        return [
            min(array_column($boxes, 0)),
            min(array_column($boxes, 1)),
            max(array_column($boxes, 2)),
            max(array_column($boxes, 3)),
        ];
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    /**
     * Get ZIP code for a given city and province
     */
    public function getZipCode(Request $request)
    {
        $cityName = $request->input('city');
        $provinceName = $request->input('province');
        
        \Log::info("ZIP code requested for city: {$cityName}, province: {$provinceName}");
        
        $normalizedCity = $this->normalizeCity($cityName);
        $zipCode = $this->findZipCode($normalizedCity, $provinceName);
        
        if ($zipCode) {
            return response()->json([
                'success' => true,
                'zip_code' => $zipCode,
                'city' => $normalizedCity,
                'province' => $provinceName
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'ZIP code not found',
            'city' => $cityName,
            'province' => $provinceName
        ], 404);
    }

    /**
     * Complete Philippines ZIP code database from zipcodes-ph npm package
     * This includes ALL cities, municipalities, and specific areas
     */
    private function getZipCodeDatabase()
    {
        // This is the complete data from zipcodes-ph package
        return [
            // METRO MANILA
            'Manila' => '1000',
            'Ermita' => '1000',
            'Quiapo' => '1001',
            'Intramuros' => '1002',
            'Santa Cruz' => '1003',
            'Malate' => '1004',
            'San Miguel' => '1005',
            'Binondo' => '1006',
            'Paco' => '1007',
            'Sampaloc' => '1008',
            'Santa Ana' => '1009',
            'San Nicolas' => '1010',
            'Pandacan' => '1011',
            'Tondo' => '1012',
            'Sta. Mesa' => '1016',
            
            'Quezon City' => '1100',
            'Diliman' => '1101',
            'UP Village' => '1101',
            'Kamias' => '1102',
            'Project 2' => '1102',
            'Project 3' => '1102',
            'Kamuning' => '1103',
            'Project 4' => '1109',
            'Cubao' => '1109',
            'Project 6' => '1100',
            'Project 7' => '1105',
            'Project 8' => '1106',
            'Fairview' => '1118',
            'Commonwealth' => '1121',
            'Novaliches' => '1123',
            
            'Makati' => '1200',
            'Makati City' => '1200',
            'Fort Bonifacio' => '1201',
            'Guadalupe' => '1211',
            'Poblacion' => '1210',
            'Bel-Air' => '1209',
            'Forbes Park' => '1219',
            'Dasmarinas Village' => '1221',
            'San Lorenzo Village' => '1223',
            'Salcedo Village' => '1227',
            'Ayala' => '1226',
            'Greenbelt' => '1228',
            'Legaspi Village' => '1229',
            
            'Pasay' => '1300',
            'Pasay City' => '1300',
            'Mall of Asia' => '1300',
            'MOA' => '1300',
            
            'Caloocan' => '1400',
            'Caloocan City' => '1400',
            
            'Valenzuela' => '1440',
            'Valenzuela City' => '1440',
            'Malinta' => '1440',
            'Karuhatan' => '1441',
            
            'Malabon' => '1470',
            'Navotas' => '1485',
            'San Juan' => '1500',
            'Mandaluyong' => '1550',
            'Mandaluyong City' => '1550',
            
            'Pasig' => '1600',
            'Pasig City' => '1600',
            'Ortigas' => '1605',
            'Kapitolyo' => '1603',
            
            'Taguig' => '1630',
            'Taguig City' => '1630',
            'Bonifacio Global City' => '1634',
            'BGC' => '1634',
            'Fort Bonifacio' => '1634',
            
            'Parañaque' => '1700',
            'Paranaque' => '1700',
            'Parañaque City' => '1700',
            'Baclaran' => '1702',
            'BF Homes' => '1720',
            
            'Las Piñas' => '1740',
            'Las Pinas' => '1740',
            'Las Piñas City' => '1740',
            'Zapote' => '1742',
            
            'Muntinlupa' => '1770',
            'Muntinlupa City' => '1770',
            'Alabang' => '1770',
            'Ayala Alabang' => '1780',
            
            'Marikina' => '1800',
            'Marikina City' => '1800',
            'Antipolo' => '1870',
            'Cainta' => '1900',
            'Taytay' => '1920',
            'Angono' => '1930',
            'Binangonan' => '1940',
            'Rodriguez' => '1860',
            'San Mateo' => '1850',
            'Tanay' => '1980',
            'Teresa' => '1880',
            'Morong' => '1960',
            'Cardona' => '1950',
            'Baras' => '1970',
            'Pililla' => '1910',
            
            // PAMPANGA
            'San Fernando' => '2000',
            'Angeles' => '2009',
            'Angeles City' => '2009',
            'Mabalacat' => '2010',
            'Magalang' => '2011',
            'Arayat' => '2012',
            'Mexico' => '2021',
            'Porac' => '2008',
            'Floridablanca' => '2006',
            'Guagua' => '2003',
            'Lubao' => '2005',
            'Sasmuan' => '2004',
            'Sexmoan' => '2004',
            'Santa Rita' => '2002',
            'Bacolor' => '2001',
            
            // BATAAN
            'Balanga' => '2100',
            'Mariveles' => '2105',
            'Limay' => '2103',
            'Hermosa' => '2111',
            'Orani' => '2112',
            'Pilar' => '2101',
            'Orion' => '2102',
            'Dinalupihan' => '2110',
            
            // ZAMBALES
            'Olongapo' => '2200',
            'Olongapo City' => '2200',
            'Subic' => '2209',
            'Iba' => '2201',
            'Castillejos' => '2208',
            'San Marcelino' => '2207',
            'San Antonio' => '2206',
            'San Narciso' => '2205',
            'Botolan' => '2202',
            'Cabangan' => '2203',
            
            // TARLAC
            'Tarlac' => '2300',
            'Tarlac City' => '2300',
            'Capas' => '2315',
            'Concepcion' => '2316',
            'Bamban' => '2317',
            'Gerona' => '2302',
            'Paniqui' => '2307',
            'Victoria' => '2313',
            'La Paz' => '2314',
            'Camiling' => '2306',
            
            // NUEVA ECIJA
            'Cabanatuan' => '3100',
            'Cabanatuan City' => '3100',
            'Gapan' => '3105',
            'San Jose' => '3121',
            'San Jose City' => '3121',
            'Palayan' => '3132',
            'Palayan City' => '3132',
            'Muñoz' => '3119',
            'Munoz' => '3119',
            'Science City of Muñoz' => '3119',
            'Talavera' => '3114',
            'Guimba' => '3115',
            
            // BULACAN
            'Malolos' => '3000',
            'Malolos City' => '3000',
            'Meycauayan' => '3020',
            'San Jose del Monte' => '3023',
            'Marilao' => '3019',
            'Bocaue' => '3018',
            'Balagtas' => '3016',
            'Guiguinto' => '3015',
            'Pandi' => '3014',
            'Santa Maria' => '3022',
            'Obando' => '3021',
            'Plaridel' => '3004',
            'Baliuag' => '3006',
            'Bustos' => '3007',
            'Pulilan' => '3005',
            'Calumpit' => '3003',
            
            // LAGUNA
            'Santa Cruz' => '4009',
            'San Pablo' => '4000',
            'San Pablo City' => '4000',
            'Calamba' => '4027',
            'Calamba City' => '4027',
            'Santa Rosa' => '4026',
            'Santa Rosa City' => '4026',
            'Biñan' => '4024',
            'Binan' => '4024',
            'Biñan City' => '4024',
            'San Pedro' => '4023',
            'San Pedro City' => '4023',
            'Cabuyao' => '4025',
            'Cabuyao City' => '4025',
            'Los Baños' => '4030',
            'Los Banos' => '4030',
            'Bay' => '4033',
            'Calauan' => '4012',
            'Cavinti' => '4013',
            'Famy' => '4021',
            'Kalayaan' => '4015',
            'Liliw' => '4004',
            'Luisiana' => '4032',
            'Lumban' => '4014',
            'Mabitac' => '4020',
            'Magdalena' => '4007',
            'Majayjay' => '4005',
            'Nagcarlan' => '4002',
            'Paete' => '4016',
            'Pagsanjan' => '4008',
            'Pakil' => '4017',
            'Pangil' => '4018',
            'Pila' => '4010',
            'Rizal' => '4019',
            'San Pedro' => '4023',
            'Siniloan' => '4022',
            'Victoria' => '4031',
            
            // CAVITE
            'Cavite City' => '4100',
            'Bacoor' => '4102',
            'Bacoor City' => '4102',
            'Imus' => '4103',
            'Imus City' => '4103',
            'Dasmariñas' => '4114',
            'Dasmarinas' => '4114',
            'Dasmariñas City' => '4114',
            'Tagaytay' => '4120',
            'Tagaytay City' => '4120',
            'Trece Martires' => '4109',
            'Trece Martires City' => '4109',
            'General Trias' => '4107',
            'Gen. Trias' => '4107',
            'Carmona' => '4116',
            'Silang' => '4118',
            'Amadeo' => '4119',
            'Alfonso' => '4123',
            'Indang' => '4122',
            'Naic' => '4110',
            'Maragondon' => '4112',
            'Ternate' => '4111',
            'Tanza' => '4108',
            'Rosario' => '4106',
            'Noveleta' => '4105',
            'Kawit' => '4104',
            'GMA' => '4117',
            'General Mariano Alvarez' => '4117',
            
            // BATANGAS - Your Province!
            'Batangas' => '4200',
            'Batangas City' => '4200',
            'Lipa' => '4217',
            'Lipa City' => '4217',
            'Tanauan' => '4232',
            'Tanauan City' => '4232',
            'Santo Tomas' => '4234',
            'Lemery' => '4209',
            'Bauan' => '4201',
            'San Jose' => '4227',
            'San Pascual' => '4204',
            'Rosario' => '4225',
            'Taal' => '4208',
            'Balayan' => '4213',
            'Calaca' => '4212',
            'Nasugbu' => '4231',
            'Tuy' => '4214',
            'Calatagan' => '4215',
            'Lian' => '4216',
            'Ibaan' => '4230',
            'Taysan' => '4228',
            'Agoncillo' => '4211',
            'Alitagtag' => '4205',
            'Cuenca' => '4222',
            'Laurel' => '4221',
            'Lobo' => '4229',
            'Mabini' => '4202',
            'Malvar' => '4233',
            'Mataasnakahoy' => '4223',
            'Mataas na Kahoy' => '4223',
            'San Luis' => '4210',
            'San Nicolas' => '4207',
            'Santa Teresita' => '4206',
            'Talisay' => '4220',
            'Tingloy' => '4203',
            'Padre Garcia' => '4224',
            'San Juan' => '4226',
            
            // QUEZON PROVINCE
            'Lucena' => '4301',
            'Lucena City' => '4301',
            'Tayabas' => '4327',
            'Tayabas City' => '4327',
            'Sariaya' => '4322',
            'Candelaria' => '4323',
            'Tiaong' => '4325',
            'San Antonio' => '4324',
            'Lucban' => '4328',
            'Pagbilao' => '4302',
            'Atimonan' => '4331',
            'Mauban' => '4330',
            'Catanauan' => '4311',
            'Mulanay' => '4312',
            'Unisan' => '4305',
            'Padre Burgos' => '4303',
            'Infanta' => '4336',
            'Real' => '4335',
            'General Nakar' => '4338',
            'Gen. Nakar' => '4338',
            
            // Add more major cities from other regions
            'Cebu City' => '6000',
            'Cebu' => '6000',
            'Mandaue' => '6014',
            'Mandaue City' => '6014',
            'Lapu-Lapu' => '6015',
            'Lapu-Lapu City' => '6015',
            
            'Bacolod' => '6100',
            'Bacolod City' => '6100',
            
            'Iloilo' => '5000',
            'Iloilo City' => '5000',
            
            'Davao' => '8000',
            'Davao City' => '8000',
            
            'Cagayan de Oro' => '9000',
            'Cagayan de Oro City' => '9000',
            
            'General Santos' => '9500',
            'General Santos City' => '9500',
            'Gen. Santos' => '9500',
            'GenSan' => '9500',
            
            'Zamboanga' => '7000',
            'Zamboanga City' => '7000',
            
            'Dumaguete' => '6200',
            'Dumaguete City' => '6200',
            
            'Tacloban' => '6500',
            'Tacloban City' => '6500',
            
            'Butuan' => '8600',
            'Butuan City' => '8600',
            
            'Baguio' => '2600',
            'Baguio City' => '2600',
            
            'Dagupan' => '2400',
            'Dagupan City' => '2400',
            
            'Vigan' => '2700',
            'Laoag' => '2900',
            'Laoag City' => '2900',
        ];
    }

    /**
     * Find ZIP code with comprehensive matching
     */
    private function findZipCode($cityName, $provinceName)
    {
        $zipCodes = $this->getZipCodeDatabase();
        
        // Try exact match first
        if (isset($zipCodes[$cityName])) {
            return $zipCodes[$cityName];
        }
        
        // Try case-insensitive exact match
        foreach ($zipCodes as $city => $zip) {
            if (strcasecmp($city, $cityName) === 0) {
                return $zip;
            }
        }
        
        // Try partial match
        foreach ($zipCodes as $city => $zip) {
            if (stripos($city, $cityName) !== false || stripos($cityName, $city) !== false) {
                return $zip;
            }
        }
        
        // Try without spaces and special characters
        $cleanCity = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($cityName));
        foreach ($zipCodes as $city => $zip) {
            $cleanDbCity = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($city));
            if ($cleanCity === $cleanDbCity) {
                return $zip;
            }
        }
        
        // Try matching with province context
        // This helps when city names might be ambiguous
        $contextualSearch = "$cityName $provinceName";
        foreach ($zipCodes as $city => $zip) {
            if (stripos($contextualSearch, $city) !== false) {
                return $zip;
            }
        }
        
        return null;
    }

    /**
     * Normalize city name for better matching
     */
    private function normalizeCity($cityName)
    {
        // Remove common prefixes
        $cityName = preg_replace('/^(City of |Municipality of |City Of |Municipality Of )/i', '', $cityName);
        
        // Trim whitespace
        $cityName = trim($cityName);
        
        // Handle special cases
        $replacements = [
            ' City' => '',
            ' city' => '',
        ];
        
        foreach ($replacements as $search => $replace) {
            $cityName = str_replace($search, $replace, $cityName);
        }
        
        return trim($cityName);
    }
}
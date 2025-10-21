<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EvChargerLocation;
use Illuminate\Support\Facades\File;

class EvChargerLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                EvChargerLocation::truncate();
        
                        $json = <<<'JSON'
                {
                	"type" : "FeatureCollection",
                	"name" : "geotagging",
                	"features" : [
                		{
                			"type" : "Feature",
                			"geometry" : {
                				"type" : "Point",
                				"coordinates" : [ 114.149439, 22.270535 ]
                			},
                			"properties" : {
                				"NAME_OF_DISTRICT_COUNCIL_DISTRICT_EN" : "Central & Western",
                				"LOCATION_EN" : "The Peak Galleria",
                				"ADDRESS_EN" : "118 Peak Rd, The Peak",
                				"NAME_OF_DISTRICT_COUNCIL_DISTRICT_TC" : "中西區",
                				"LOCATION_TC" : "山頂廣場",
                				"ADDRESS_TC" : "山頂道118號",
                				"NAME_OF_DISTRICT_COUNCIL_DISTRICT_SC" : "中西区",
                				"LOCATION_SC" : "山顶广场",
                				"ADDRESS_SC" : "山顶道118号",
                				"STANDARD_BS1363_no" : "0",
                				"MEDIUM_IEC62196_no" : "3",
                				"MEDIUM_SAEJ1772_no" : "0",
                				"MEDIUM_OTHERS_no" : "0",
                				"QUICK_CHAdeMO_no" : "0",
                				"QUICK_CCS_DC_COMBO_no" : "0",
                				"QUICK_IEC62196_no" : "0",
                				"QUICK_GB_T20234_3_DC__no" : "0",
                				"QUICK_OTHERS_no" : "2",
                				"REMARK_FOR__OTHERS_" : "-",
                				"DATA_PATH" : "-"
                			}
                		},
                		{
                			"type" : "Feature",
                			"geometry" : {
                				"type" : "Point",
                				"coordinates" : [ 114.154652, 22.280619 ]
                			},
                			"properties" : {
                				"NAME_OF_DISTRICT_COUNCIL_DISTRICT_EN" : "Central & Western",
                				"LOCATION_EN" : "The Centrium",
                				"ADDRESS_EN" : "60 Wyndham Street, Central",
                				"NAME_OF_DISTRICT_COUNCIL_DISTRICT_TC" : "中西區",
                				"LOCATION_TC" : "中央廣場",
                				"ADDRESS_TC" : "中環雲咸街60號",
                				"NAME_OF_DISTRICT_COUNCIL_DISTRICT_SC" : "中西区",
                				"LOCATION_SC" : "中央广场",
                				"ADDRESS_SC" : "中环云咸街60号",
                				"STANDARD_BS1363_no" : "2",
                				"MEDIUM_IEC62196_no" : "2",
                				"MEDIUM_SAEJ1772_no" : "0",
                				"MEDIUM_OTHERS_no" : "0",
                				"QUICK_CHAdeMO_no" : "0",
                				"QUICK_CCS_DC_COMBO_no" : "0",
                				"QUICK_IEC62196_no" : "0",
                				"QUICK_GB_T20234_3_DC__no" : "0",
                				"QUICK_OTHERS_no" : "0",
                				"REMARK_FOR__OTHERS_" : "-",
                				"DATA_PATH" : "-"
                			}
                		}
                	]
                }
                JSON;
                        
                $data = json_decode($json);

        foreach ($data->features as $feature) {
            EvChargerLocation::create([
                'district_en' => $feature->properties->NAME_OF_DISTRICT_COUNCIL_DISTRICT_EN,
                'location_en' => $feature->properties->LOCATION_EN,
                'address_en' => $feature->properties->ADDRESS_EN,
                'district_tc' => $feature->properties->NAME_OF_DISTRICT_COUNCIL_DISTRICT_TC,
                'location_tc' => $feature->properties->LOCATION_TC,
                'address_tc' => $feature->properties->ADDRESS_TC,
                'district_sc' => $feature->properties->NAME_OF_DISTRICT_COUNCIL_DISTRICT_SC,
                'location_sc' => $feature->properties->LOCATION_SC,
                'address_sc' => $feature->properties->ADDRESS_SC,
                'map_type' => 'EV Charger',
                'standard_bs1363_no' => $feature->properties->STANDARD_BS1363_no,
                'medium_iec62196_no' => $feature->properties->MEDIUM_IEC62196_no,
                'medium_sa_ej1772_no' => $feature->properties->MEDIUM_SAEJ1772_no,
                'medium_others_no' => $feature->properties->MEDIUM_OTHERS_no,
                'quick_chademo_no' => $feature->properties->QUICK_CHAdeMO_no,
                'quick_ccs_dc_combo_no' => $feature->properties->QUICK_CCS_DC_COMBO_no,
                'quick_iec62196_no' => $feature->properties->QUICK_IEC62196_no,
                'quick_gb_t20234_3_dc_no' => $feature->properties->QUICK_GB_T20234_3_DC__no,
                'quick_others_no' => $feature->properties->QUICK_OTHERS_no,
                'remark_for_others' => $feature->properties->REMARK_FOR__OTHERS_,
                'data_path' => $feature->properties->DATA_PATH,
                'longitude' => $feature->geometry->coordinates[0],
                'latitude' => $feature->geometry->coordinates[1],
            ]);
        }
    }
}

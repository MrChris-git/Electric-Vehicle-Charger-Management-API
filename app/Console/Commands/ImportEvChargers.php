<?php

namespace App\Console\Commands;

use App\Models\EvChargerLocation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ImportEvChargers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:evchargers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import EV charger locations from a JSON file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Importing EV charger locations...');

        $filePath = database_path('data/EV_Charger_converted.json');

        if (!File::exists($filePath)) {
            $this->error('The data file does not exist at database/data/EV_Charger_converted.json');
            return 1;
        }

        EvChargerLocation::truncate();

        $json = File::get($filePath);
        $data = json_decode($json);

        $count = 0;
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
            $count++;
        }

        $this->info("Successfully imported {$count} records.");
        return 0;
    }
}

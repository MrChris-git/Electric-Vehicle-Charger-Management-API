<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Facility;
use Illuminate\Support\Facades\File;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(public_path('data/EV_Charger_converted.json'));
        $data = json_decode($json);

        foreach ($data->features as $feature) {
            Facility::create([
                'districtID' => $feature->properties->NAME_OF_DISTRICT_COUNCIL_DISTRICT_EN,
                'map_type' => 'EV Charger',
                'name_e' => $feature->properties->LOCATION_EN,
                'address_e' => $feature->properties->ADDRESS_EN,
            ]);
        }
    }
}

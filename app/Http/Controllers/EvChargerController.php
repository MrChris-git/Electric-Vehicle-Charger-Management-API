<?php

namespace App\Http\Controllers;

use App\Models\EvChargerLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EvChargerController extends Controller
{
    public function index()
    {
        return EvChargerLocation::all();
    }

    public function show($id)
    {
        return EvChargerLocation::findOrFail($id);
    }

    public function searchByAddress($address)
    {
        $wildcardAddress = "%{$address}%";
        return EvChargerLocation::where('address_en', 'LIKE', $wildcardAddress)
            ->orWhere('address_tc', 'LIKE', $wildcardAddress)
            ->orWhere('address_sc', 'LIKE', $wildcardAddress)
            ->get();
    }

    public function searchByDistrict($district)
    {
        $wildcardDistrict = "%{$district}%";
        return EvChargerLocation::where('district_en', 'LIKE', $wildcardDistrict)
            ->orWhere('district_tc', 'LIKE', $wildcardDistrict)
            ->orWhere('district_sc', 'LIKE', $wildcardDistrict)
            ->get();
    }

    public function searchByLocation($location)
    {
        $wildcardLocation = "%{$location}%";
        return EvChargerLocation::where('location_en', 'LIKE', $wildcardLocation)
            ->orWhere('location_tc', 'LIKE', $wildcardLocation)
            ->orWhere('location_sc', 'LIKE', $wildcardLocation)
            ->get();
    }

    public function searchByFullAddress($fullAddress)
    {
        $wildcardFullAddress = "%{$fullAddress}%";
        return EvChargerLocation::where(DB::raw("CONCAT(district_en, location_en, address_en)"), 'LIKE', $wildcardFullAddress)
            ->orWhere(DB::raw("CONCAT(district_tc, location_tc, address_tc)"), 'LIKE', $wildcardFullAddress)
            ->orWhere(DB::raw("CONCAT(district_sc, location_sc, address_sc)"), 'LIKE', $wildcardFullAddress)
            ->get();
    }

    public function searchByRadius($latitude, $longitude, $radius)
    {
        $haversine = "(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))";
        return EvChargerLocation::select("*")
            ->selectRaw("{$haversine} AS distance", [$latitude, $longitude, $latitude])
            ->having("distance", "<", $radius)
            ->orderBy("distance")
            ->get();
    }

    public function getDistricts()
    {
        $districts = EvChargerLocation::select('district_en', 'district_tc', 'district_sc')->distinct()->get();
        $output = ['en' => [], 'tc' => [], 'sc' => []];
        foreach ($districts as $district) {
            $output['en'][] = $district->district_en;
            $output['tc'][] = $district->district_tc;
            $output['sc'][] = $district->district_sc;
        }
        return $output;
    }

    public function getLocations()
    {
        $locations = EvChargerLocation::select('location_en', 'location_tc', 'location_sc')->distinct()->get();
        $output = ['en' => [], 'tc' => [], 'sc' => []];
        foreach ($locations as $location) {
            $output['en'][] = $location->location_en;
            $output['tc'][] = $location->location_tc;
            $output['sc'][] = $location->location_sc;
        }
        return $output;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'address_en' => 'required',
        ]);

        $location = EvChargerLocation::create($request->all());

        return response()->json(['status' => 'success', 'message' => 'EV charger location is added', 'data' => $location], 201);
    }

    public function update(Request $request, $id)
    {
        $location = EvChargerLocation::findOrFail($id);
        $location->update($request->all());

        return response()->json(['status' => 'success', 'message' => "EV charger location is updated"]);
    }

    public function destroy($id)
    {
        $location = EvChargerLocation::findOrFail($id);
        $location->delete();

        return response()->json(['status' => 'success', 'message' => "evcharger {$id} deleted"]);
    }
}

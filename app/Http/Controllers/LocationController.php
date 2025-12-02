<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\LocationDistrict;
use App\Models\LocationMunicipality;
use App\Models\LocationState;
use App\Models\LocationTole;
use Illuminate\Filesystem\Cache;

class LocationController extends Controller
{


    public function getLocationAllDistrict(Request $request)
    {
        return LocationDistrict::orderBy('name', 'asc')->get();
    }
    public function getLocationDistrict(Request $request)
    {
        return LocationDistrict::where('state_id', $request->state)->orderBy('name', 'asc')->get();
    }
    public function getLocationMunicipality(Request $request)
    {
        return LocationMunicipality::where('district_id', $request->district)->orderBy('name', 'asc')->get();
    }
    public function getLocationTole(Request $request)
    {
        return LocationTole::where('municipality_id', $request->municipality)->orderBy('name', 'asc')->get();
    }

    public function index()
    {
        return view('/location/index', [
            'page_title' => 'Location Management',
            'page_description' => 'Some description for the page',
            'logo' => "images/logo.png",
            'logoText' => "images/logo-text.png",
            'action' => 'property_add',
            'data' => LocationMunicipality::with('state', 'district')->get(),
            'states' => LocationState::all(),
            'districts' => LocationDistrict::all(),
        ]);
    }

    public function state()
    {
        return view('/location/state', [
            'page_title' => 'Location Management',
            'page_description' => 'Some description for the page',
            'logo' => "images/logo.png",
            'logoText' => "images/logo-text.png",
            'action' => 'property_add',
            'data' => LocationState::all(),
        ]);
    }

    public function stateStore(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string'],
        ]);
        LocationState::create([
            'name' => $request->name,
            'name_np' => $request->name_np,
        ]);




        return response([
            'status' => 'success',
            'message' => 'Saved Success',
            'redirectUrl' => url()->previous(),
        ]);
    }
    public function stateedit($id)
    {
        $state = LocationState::find($id);
        return view('location/stateedit', ['states' => $state]);
    }

    public function stateupdate(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'string'],
        ]);

        $state = LocationState::findOrFail($id);

        $state->update([
            'name' => $request->name,
            'name_np' => $request->name_np,
        ]);

        return response([
            'status' => 'success',
            'message' => 'Saved Success',
            'redirectUrl' => url()->previous(),
        ]);
    }


    public function district()
    {
        return view('/location/district', [
            'page_title' => 'Location Management',
            'page_description' => 'Some description for the page',
            'logo' => "images/logo.png",
            'logoText' => "images/logo-text.png",
            'action' => 'property_add',
            'states' => LocationState::all(),
            'data' => LocationDistrict::with('state')->get(),
            // LocationDistrict::get('name'),

        ]);
    }

    public function districtStore(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string'],
            'state' => ['required', 'numeric'],
        ]);
        LocationDistrict::create([
            'state_id' => $request->state,
            'name' => $request->name,
            'name_np' => $request->name_np,
        ]);



        return response([
            'status' => 'success',
            'message' => 'Saved Success',
            'redirectUrl' => url()->previous(),
        ]);
    }
    public function districtedit($id)
    {
        $district = LocationDistrict::find($id);
        return view('location/districtedit', ['districts' => $district]);
    }

    public function districtupdate(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'string'],
        ]);

        $district = LocationDistrict::findOrFail($id);

        $district->update([

            'name' => $request->name,
            'name_np' => $request->name_np,
        ]);

        return response([
            'status' => 'success',
            'message' => 'Saved Success',
            'redirectUrl' => url()->previous(),
        ]);
    }


    public function municipalityStore(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string'],
            'state' => ['required', 'numeric'],
            'district' => ['required', 'numeric'],
        ]);

        LocationMunicipality::create([
            'state_id' => $request->state,
            'district_id' => $request->district,
            'name' => $request->name,
            'name_np' => $request->name_np,
        ]);


        return response([
            'status' => 'success',
            'message' => 'Saved Success',
            'redirectUrl' => url()->previous(),
        ]);
    }
    public function municipalityedit($id)
    {
        $municipality = LocationMunicipality::find($id);
        return view('location/indexedit', ['municipalities' => $municipality]);
    }

    public function municipalityupdate(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'string'],

        ]);

        $municipality = LocationMunicipality::findOrFail($id);

        $municipality->update([
            'name' => $request->name,
            'name_np' => $request->name_np,
        ]);

        return response([
            'status' => 'success',
            'message' => 'Saved Success',
            'redirectUrl' => url()->previous(),
        ]);
    }

    public function tole()
    {
        return view('/location/tole', [
            'page_title' => 'Location Management',
            'page_description' => 'Some description for the page',
            'logo' => "images/logo.png",
            'logoText' => "images/logo-text.png",
            'action' => 'property_add',
            'data' => LocationTole::with('state', 'district', 'municipality')->get(),
            'municipalities' => LocationMunicipality::all(),
            'states' => LocationState::all(),
            'districts' => LocationDistrict::all(),
        ]);
    }

    public function toleStore(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string'],
            'state' => ['required', 'numeric'],
            'district' => ['required', 'numeric'],
            'municipality' => ['required', 'numeric'],
        ]);

        LocationTole::create([
            'state_id' => $request->state,
            'district_id' => $request->district,
            'municipality_id' => $request->municipality,
            'name' => $request->name,
            'name_np' => $request->name_np,
        ]);


        return response([
            'status' => 'success',
            'message' => 'Saved Success',
            'redirectUrl' => url()->previous(),
        ]);
    }
    public function toleedit($id)
    {
        $tole = LocationTole::find($id);
        return view('/location/toleedit', ['toles' => $tole]);
    }

    public function toleupdate(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'string'],
        ]);
        $tole = LocationTole::findOrFail($id);

        $tole->update([
            'name' => $request->name,
            'name_np' => $request->name_np,
        ]);

        return response([
            'status' => 'success',
            'message' => 'Saved Success',
            'redirectUrl' => url()->previous(),
        ]);
    }
}

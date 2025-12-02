<?php

namespace App\Http\Controllers;

use App\Models\AddMudda;
use App\Models\LocationMunicipality;
use App\Models\LocationState;
use App\Models\LocationDistrict;
use App\Models\Mudda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class MuddaController extends Controller

{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('mudda/create', [
            'mudda' => Mudda::where('status', true)->orderBy('created_at', 'desc')->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('mudda/create', [
            'municipality' => LocationMunicipality::with('district', 'state')->get(),
            'states' => LocationState::get(['id', 'name']),
            'district' => LocationDistrict::get(['id', 'name']),
        ]);
    }


    public function store(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'darta_miti_dekhi' => 'required|string',
            "darta_miti_samma" => 'required|string',
            "aarthik_barsha" => 'required',
            "darta_number" => 'required|string',
            "bisaye" => 'required|string',
            "muddako_kisim" => 'required|string',
            "muddako_stithi" => 'required|string',
            "ward" => 'integer|required',
            "pakshya" => 'required|string',
            "bipakshya" => 'required|string',
        ]);

        DB::beginTransaction();
        try {

            Mudda::create([
                'darta_miti_dekhi' => $request->darta_miti_dekhi,
                'darta_miti_samma' => $request->darta_miti_samma,
                'aarthik_barsha' => $request->aarthik_barsha,
                'darta_number' => $request->darta_number,
                'bisaye' => $request->bisaye,
                'muddako_kisim' => $request->muddako_kisim,
                'muddako_stithi' => $request->muddako_stithi,
                'ward' => $request->ward,
                'pakshya' => $request->pakshya,
                'bipakshya' => $request->bipakshya,
                'fiscal_year' => $request->aarthik_barsha,


            ]);

            $response = response([
                'status' => 'success',
                'message' => 'Mudda created successfully',
                'redirectUrl' => url()->previous(),
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            \Log::info($e);

            $response = response([
                'status' => 'success',
                'message' => 'Server Error !!',
            ]);
        }

        return $response;
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = Mudda::find($id);
        $data->update([
            'status' => false
        ]);
        return response([
            'status' => 'success',
            'message' => 'Delete Success',
            'redirectUrl' => url()->previous(),
        ]);    }
}

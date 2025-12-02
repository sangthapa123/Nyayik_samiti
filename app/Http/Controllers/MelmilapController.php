<?php

namespace App\Http\Controllers;

use App\Models\LocationDistrict;
use App\Models\LocationMunicipality;
use App\Models\LocationState;
use App\Models\Melmilap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MelmilapController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
     }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request, $details_id)
    {
        return view('melmilap/melmilapKarta',[
            
            'melmilap' => Melmilap::where('status', true)->orderBy('created_at', 'desc')->paginate(2),
            'states' => LocationState::get(['id', 'name']),
            'district' => LocationDistrict::get(['id', 'name']),
            'districts' => LocationDistrict::get(),
            'states' => LocationState::get(['id', 'name']),
            'district' => LocationDistrict::get(['id', 'name']),
            'municipality' => LocationMunicipality::with('district', 'state')->get(),
            'districts' => LocationDistrict::get(),
            'id' => $details_id,


        ]);   
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // $request->validate([
        //     'full_name' => 'required|string',
        //     'municipality' => 'required|string',
        //     'state' => 'nullable|string',
        //     'district' => 'nullable|string',
        //     'email' => 'required|string',
        //     'phone' => 'numeric|required',
        //     'photo' => 'required|image|mimes:jpeg,jpg|max:2048',
        //     'ward' => 'required|numeric',
        // ]);
        
    // dd($request->all());
        DB::beginTransaction();
        try {
            $filename = "";
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '.' . $extension;
                $path = 'image/';
                $file->move('public/' . $path, $filename);
                $filename = $path . $filename;
            }
           
            
            Melmilap::create([
                'full_name' => $request->full_name,
                'municipality' => $request->municipality,
                'email' => $request->email,
                'state' => $request->state,
                'phone' => $request->phone,
                'district' => $request->district,
                'photo' => $filename,
                'ward' => $request->ward,
                'fiscal_year' => currentFiscalYear(),    
            ]);

            $response = response([
                'status' => 'success',
                'message' => 'MelmilapKarta created successfully',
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
        $data = Melmilap::find($id);
        $data->update([
            'status' => false
        ]);
        return response([
            'status' => 'success',
            'message' => 'Delete Success',
            'redirectUrl' => url()->previous(),
        ]);
    }
}

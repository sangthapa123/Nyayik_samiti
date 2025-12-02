<?php

namespace App\Http\Controllers;
use App\Models\OfficeInfo;

use Illuminate\Http\Request;

class OfficeInfoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('office/index',[
            'office' => OfficeInfo::first()
        ]);    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_nep' => ['required','string'],
            'name_eng' => ['required','string'],
            'subname_nep' => ['required','string'],
            'subname_eng' => ['required','string'],
            'address_nep' => ['required','string'],
            'address_eng' => ['required','string'],
            
        ]);

        $ofc = OfficeInfo::first();
        if(!$ofc) {
            $request->validate([
                'logo' => ['required'],
                
            ]);
        }

        $filename = "";
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $path = 'uploads/logo/';

            $file->move('public/'.$path, $filename);

            $filename = $path.$filename;
        }
        
        if($ofc){

            $ofc->update([
                'name_np' => $request->name_nep,
                'name_en' => $request->name_eng,
                'sub_name_np' => $request->subname_nep,
                'sub_name_en' => $request->subname_eng,
                'address_np' => $request->address_nep,
                'address_en' => $request->address_eng,
                'local_logo' => $filename ? $filename  : $ofc->local_logo,
                'field_1',
                'field_2',
                'field_3',
                'field_4',
                
            ]);
        } else {


            OfficeInfo::create([
                'name_np' => $request->name_nep,
                'name_en' => $request->name_eng,
                'sub_name_np' => $request->subname_nep,
                'sub_name_en' => $request->subname_eng,
                'address_np' => $request->address_nep,
                'address_en' => $request->address_eng,
                'local_logo' => $filename,
                'field_1',
                'field_2',
                'field_3',
                'field_4',
            ]);
        }

        \Cache::forget('officeInfo');



        return response([
            'status' => 'success',
            'message' => 'Successfully Updated !',
            'redirectUrl' => url()->previous(),
        ]);    }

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
        //
    }
}

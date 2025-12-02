<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setup;

class SetupController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('setup/setup',[
            'setups'=> Setup::all()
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
            'value' => 'required|string',
            "value_nep" => 'nullable',
            
        ]);


        Setup::create([
            'type' => $request->type,
            'value' => $request->value,
            'value_nep' => $request->value_nep,
            
        ]);

        return response([
            'status' => 'success',
            'message'=>'Created Success',
            'redirectUrl'=>url()->previous(),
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
        $setup=Setup::find($id);
        return view('setup/edit',['setups'=>$setup]);    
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
        $request->validate([
            'value' => 'required|string',
            "value_nep" => 'nullable',
            
        ]);

        
        $setup=Setup::find($id);
        $setup->type = $request->type;
        $setup->value = $request->value;
        $setup->value_nep = $request->value_nep;
        $setup->update();

        return response([
            'status' => 'success',
            'message'=>'Updated Success',
            'redirectUrl'=>url('setup'),
        ]);    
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

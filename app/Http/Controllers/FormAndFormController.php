<?php

namespace App\Http\Controllers;

use App\Models\DateFiles;
use App\Models\LocationDistrict;
use App\Models\LocationMunicipality;
use App\Models\LocationState;
use Illuminate\Support\Facades\DB;
use App\Models\BiPakshya;
use Illuminate\Http\Request;

class FormAndFormController extends Controller
{
    public function index()
    {
    }

    public function create(Request $request, $details_id)
    {
        return view('dateAndfiles/create', [
            'states' => LocationState::get(['id', 'name']),
            'district' => LocationDistrict::get(['id', 'name']),
            'municipality' => LocationMunicipality::with('district', 'state')->get(),
            'districts' => LocationDistrict::get(),
            'bipakshyamudda' => DateFiles::where('status', true)->orderBy('created_at', 'desc')->paginate(4),
            'id' => $details_id,
            'dates' => DateFiles::orderBy('created_at', 'desc')->paginate(4),

        ]);
    }

    public function store(request $request, $details_id)
    {
        DB::beginTransaction();
        try {
            // dd($request->all());
            $filename = "";
            if ($request->hasFile('nibedan_baris')) {
                $file = $request->file('nibedan_baris');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '.' . $extension;
                $path = 'image/';
                $file->move('public/' . $path, $filename);
                $filename = $path . $filename;
            }
            $filename1 = "";
            if ($request->hasFile('nagariktako_pratilipi')) {
                $file = $request->file('nagariktako_pratilipi');
                $extension = $file->getClientOriginalExtension();
                $filename1 = time() . '.' . $extension;
                $path = 'image/';
                $file->move('public/' . $path, $filename1);
                $filename1 = $path . $filename1;
            }

            DateFiles::create([

                'tarekh_miti' => $request->tarekh_miti,
                'myad_jari_miti' => $request->myad_jari_miti,
                'myad_bujheko_miti' => $request->myad_bujheko_miti,
                'pesi_miti' => $request->pesi_miti,
                'faisala_miti' => $request->faisala_miti,
                'nibedan_baris' => $filename,
                'nagariktako_pratilipi' => $filename1,
                'fiscal_year' => currentFiscalYear(),
            ]);
            // $response = response([
            //     'status' => 'success',
            //     'message' => 'Mudda created successfully',
            //     'redirectUrl' => url()->previous(),
            // ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            \Log::info($e);

            // $response = response([
            //     'status' => 'success',
            //     'message' => 'Server Error !!',

            // ]);
        }

        return  url()->previous();
    }
}

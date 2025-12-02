<?php

namespace App\Http\Controllers;

use App\Models\AddMudda;
use App\Models\LocationDistrict;
use App\Models\LocationTole;
use App\Models\LocationMunicipality;
use App\Models\LocationState;
use App\Models\Sambandhit;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SambandhitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

    }

    public function create(Request $request, $details_id)
    {
        return view('sambandhit/create', [
            'states' => LocationState::get(['id', 'name']),
            'district' => LocationDistrict::get(['id', 'name']),
            'municipality' => LocationMunicipality::with('district', 'state')->get(),
            'districts' => LocationDistrict::get(),
            'pakshyamudda' => Sambandhit::where('status', true)->orderBy('created_at', 'desc')->paginate(1),
            'id' => $details_id,
            'sastha' => Sambandhit::where('sambandhit_prakar', 'संस्था')->orderBy('created_at', 'desc')->paginate(2),
            'bekti' => Sambandhit::where('sambandhit_prakar', 'व्यक्ति')->orderBy('created_at', 'desc')->paginate(2),
        ]);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
           
            $parameters = $request->route()->parameters();
            $details_id = $parameters['details_id'];

            // $municipalitySambandhit = LocationMunicipality::find($request->Sambandhit_municipality);
            // $municipalitySambandhitSastha = LocationMunicipality::find($request->Sambandhit_sastha_municipality);

            // Sambandhit::create([
            //     'case_prakar' => $request->case_prakar,
            //     'sambandhit_prakar' => $request->sambandhit_prakar,
            //     'sambandhit_full_name' => $request->sambandhit_full_name ?? "",
            //     'sambandhit_age' => $request->sambandhit_age ?? 0,
            //     'sambandhit_phone' => $request->sambandhit_phone ?? "",
            //     'sambandhit_municipality' => $request->sambandhit_municipality ?? "",
            //     // 'Sambandhit_province' => $municipalitySambandhit>state_id, 
            //     // 'Sambandhit_district' => $municipalitySambandhit->district_id,
            //     'sambandhit_ward' => $request->sambandhit_ward ?? " ",
            //     'sambandhit_tole' => $request->sambandhit_tole  ?? " ",
            //     'sambandhit_father_name' => $request->sambandhit_father_name ?? " ",
            //     'sambandhit_bajeko_name' => $request->sambandhit_bajeko_name ?? " ",
            //     'sambandhit_citizenship_no' => $request->sambandhit_citizenship_no ?? " ",
            //     'sambandhit_NagariktaJari_Miti' => $request->sambandhit_NagariktaJari_Miti ?? " ",
            //     'sambandhit_Nagariktajari_jilla' => $request->sambandhit_Nagariktajari_jilla ?? " ",
            //     'sambandhit_sastha_name' => $request->sambandhit_sastha_name ?? "",
            //     'sambandhit_sastha_darta_no' => $request->sambandhit_sastha_darta_no ?? "",
            //     'sambandhit_sastha_darta_miti' => $request->sambandhit_sastha_darta_miti ?? "",
            //     'sambandhit_sastha_darta_karyelaye' => $request->sambandhit_sastha_darta_karyelaye ?? "",
            //     'sambandhit_sastha_municipality' => $request->sambandhit_sastha_municipality ?? "",
            //     // 'sambandhit_sastha_province' => $municipalitySambandhitSastha->state_id,
            //     // 'sambandhit_sastha_district' => $municipalitySambandhitSastha->district_id,
            //     'sambandhit_sastha_ward' => $request->sambandhit_sastha_ward ?? "",
            //     'sambandhit_sastha_tole' => $request->sambandhit_sastha_tole ?? "",
            //     'sambandhit_sastha_phone' => $request->sambandhit_sastha_phone ?? "",
            //     'fiscal_year' => currentFiscalYear(),

            // ]);
            if ($request->has('formData') && is_array($request->formData)) {
                foreach ($request->formData as $formData) {
                    // $this->validate(
                    //     $formData,
                    //     [
                    //         'sambandhit_full_name' => 'required',

                    //     ]
                    // );
                }

                foreach ($request->formData as $formData) {
                    // dd($formData);
                    $data = new Sambandhit();
                    $data->sambandhit_prakar = $formData['sambandhit_prakar'] ?? '';
                    $data->nibedan_id = $details_id;
                    $data->case_prakar = $formData['case_prakar'] ?? '';
                    $data->sambandhit_full_name = $formData['sambandhit_full_name'] ?? '';
                    $data->sambandhit_age = $formData['sambandhit_age'] ?? 0;
                    $data->sambandhit_phone = $formData['sambandhit_phone'] ?? '';
                    $data->sambandhit_municipality = $formData['sambandhit_municipality'] ?? '';
                    $data->sambandhit_ward = $formData['sambandhit_ward'] ?? '';
                    $data->sambandhit_tole = $formData['sambandhit_tole'] ?? '';
                    $data->sambandhit_father_name = $formData['sambandhit_father_name'] ?? '';
                    $data->sambandhit_bajeko_name = $formData['sambandhit_bajeko_name'] ?? '';
                    $data->sambandhit_citizenship_no = $formData['sambandhit_citizenship_no'] ?? '';
                    $data->sambandhit_NagariktaJari_Miti = $formData['sambandhit_NagariktaJari_Miti'] ?? '';
                    $data->sambandhit_Nagariktajari_jilla = $formData['sambandhit_Nagariktajari_jilla'] ?? '';
                    $data->sambandhit_sastha_name = $formData['sambandhit_sastha_name'] ?? '';
                    $data->sambandhit_sastha_darta_no = $formData['sambandhit_sastha_darta_no'] ?? '';
                    $data->sambandhit_sastha_darta_miti = $formData['sambandhit_sastha_darta_miti'] ?? '';
                    $data->sambandhit_sastha_darta_karyelaye = $formData['sambandhit_sastha_darta_karyelaye'] ?? '';
                    $data->sambandhit_sastha_municipality = $formData['sambandhit_sastha_municipality'] ?? '';
                    $data->sambandhit_sastha_ward = $formData['sambandhit_sastha_ward'] ?? '';
                    $data->sambandhit_sastha_tole = $formData['sambandhit_sastha_tole'] ?? '';
                    $data->sambandhit_sastha_phone = $formData['sambandhit_sastha_phone'] ?? '';
                    $data->fiscal_year = currentFiscalYear();
                    $data->save();
                }
            }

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
        $sambandhit = Sambandhit::find($id);
        return view('sambandhit/edit', [
            'addmudda' => $sambandhit,
            'addmudda' => Sambandhit::where('status', true),
            'states' => LocationState::get(['id', 'name']),
            'district' => LocationDistrict::get(['id', 'name']),
            'municipality' => LocationMunicipality::with('district', 'state')->get(),
            'districts' => LocationDistrict::get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $details_id, $id)
    {
        $update = Sambandhit::findOrFail($id);

        DB::beginTransaction();
        try {
            $update = Sambandhit::findOrFail($id);

            $municipalitySambandhit = LocationMunicipality::find($request->sambandhit_municipality);
            $municipalitySamabandhit = LocationMunicipality::find($request->sambandhit_sastha_municipality);

            $update::update([
                'case_prakar' => $request->case_prakar,
                'sambandhit_prakar' => $request->sambandhit_prakar,
                'sambandhit_full_name' => $request->sambandhit_full_name,
                'sambandhit_age' => $request->sambandhit_age,
                'sambandhit_phone' => $request->sambandhit_phone,
                'sambandhit_municipality' => $request->sambandhit_municipality,
                'sambandhit_province' => $municipalitySambandhit->state_id,
                'sambandhit_district' => $municipalitySambandhit->district_id,
                'sambandhit_ward' => $request->sambandhit_ward,
                'sambandhit_tole' => $request->sambandhit_tole,
                'sambandhit_father_name' => $request->sambandhit_father_name,
                'sambandhit_bajeko_name' => $request->sambandhit_bajeko_name,
                'sambandhit_citizenship_no' => $request->sambandhit_citizenship_no,
                'sambandhit_NagariktaJari_Miti' => $request->sambandhit_NagariktaJari_Miti,
                'sambandhit_Nagariktajari_jilla' => $request->sambandhit_Nagariktajari_jilla,
                'sambandhit_sastha_name' => $request->sambandhit_sastha_name,
                'sambandhit_sastha_darta_no' => $request->sambandhit_sastha_darta_no,
                'sambandhit_sastha_darta_miti' => $request->sambandhit_sastha_darta_miti,
                'sambandhit_sastha_darta_karyelaye' => $request->sambandhit_sastha_darta_karyelaye,
                'sambandhit_sastha_municipality' => $request->sambandhit_sastha_municipality,
                'sambandhit_sastha_province' => $municipalitySamabandhit->state_id,
                'sambandhit_sastha_district' => $municipalitySamabandhit->district_id,
                'sambandhit_sastha_ward' => $request->sambandhit_sastha_ward,
                'sambandhit_sastha_tole' => $request->sambandhit_sastha_tole,
                'sambandhit_sastha_phone' => $request->sambandhit_sastha_phone,

            ]);

            $response = response([
                'status' => 'success',
                'message' => 'Mudda Sambandhit updated successfully',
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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = Sambandhit::find($id);
        $data->update([
            'status' => false
        ]);
        return response([
            'status' => 'success',
            'message' => 'Delete Success',
            'redirectUrl' => url()->previous(),
        ]);
    }
    public function sambandhitList()
    {
        return view('sambandhit/index', [
            'sambandhit' => Sambandhit::where('status', true)->orderBy('created_at', 'desc')->paginate(10),

        ]);
    }
}

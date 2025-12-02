<?php

namespace App\Http\Controllers;

use App\Models\AddMudda;
use App\Models\LocationDistrict;
use App\Models\LocationTole;
use App\Models\LocationMunicipality;
use App\Models\LocationState;
use App\Models\BiPakshya;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class BipakshyaController extends Controller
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
        return view('bipakshya/create', [
            'states' => LocationState::get(['id', 'name']),
            'district' => LocationDistrict::get(['id', 'name']),
            'municipality' => LocationMunicipality::with('district', 'state')->get(),
            'districts' => LocationDistrict::get(),
            'bipakshyamudda' => BiPakshya::where('status', true)->orderBy('created_at', 'desc')->paginate(1),
            'id' => $details_id,
            'bekti' => BiPakshya::where('bipakshya_prakar', 'व्यक्ति')->orderBy('created_at', 'desc')->paginate(2),
            'sastha' => BiPakshya::where('bipakshya_prakar', 'संस्था')->orderBy('created_at', 'desc')->paginate(2),


        ]);
    }


    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            // dd($request->all());
            $parameters = $request->route()->parameters();
            $details_id = $parameters['details_id'];
            // $municipalityPakshya = LocationMunicipality::find($request->pakshya_municipality);
            // $municipalityPakshyaSastha = LocationMunicipality::find($request->pakshya_sastha_municipality);
            // dd($details_id);

            // multiple forms and bipakshya entry
            // dd($request->bipakshya_prakar);
            
            if ($request->has('formData') && is_array($request->formData)) {
                // foreach ($request->formData as $formData) {
                //     $this->validate(
                //         $formData,
                //         [
                //             'bipakshya_full_name' => 'required',

                //         ]
                //     );
                // }

                foreach ($request->formData as $formData) {
                    // dd($formData);
                    $data = new BiPakshya();
                    $data->bipakshya_prakar = $formData['bipakshya_prakar'] ?? '';
                    $data->nibedan_id = $details_id;
                    $data->case_prakar = $formData['case_prakar'] ?? '';
                    $data->bipakshya_full_name = $formData['bipakshya_full_name'] ?? '';
                    $data->bipakshya_age = $formData['bipakshya_age'] ?? 0;
                    $data->bipakshya_phone = $formData['bipakshya_phone'] ?? '';
                    $data->bipakshya_municipality = $formData['bipakshya_municipality'] ?? '';
                    $data->bipakshya_ward = $formData['bipakshya_ward'] ?? '';
                    $data->bipakshya_tole = $formData['bipakshya_tole'] ?? '';
                    $data->bipakshya_father_name = $formData['bipakshya_father_name'] ?? '';
                    $data->bipakshya_bajeko_name = $formData['bipakshya_bajeko_name'] ?? '';
                    $data->bipakshya_citizenship_no = $formData['bipakshya_citizenship_no'] ?? '';
                    $data->bipakshya_NagariktaJari_Miti = $formData['bipakshya_NagariktaJari_Miti'] ?? '';
                    $data->bipakshya_Nagariktajari_jilla = $formData['bipakshya_Nagariktajari_jilla'] ?? '';
                    $data->bipakshya_sastha_name = $formData['bipakshya_sastha_name'] ?? '';
                    $data->bipakshya_sastha_darta_no = $formData['bipakshya_sastha_darta_no'] ?? '';
                    $data->bipakshya_sastha_darta_miti = $formData['bipakshya_sastha_darta_miti'] ?? '';
                    $data->bipakshya_sastha_darta_karyelaye = $formData['bipakshya_sastha_darta_karyelaye'] ?? '';
                    $data->bipakshya_sastha_municipality = $formData['bipakshya_sastha_municipality'] ?? '';
                    $data->bipakshya_sastha_ward = $formData['bipakshya_sastha_ward'] ?? '';
                    $data->bipakshya_sastha_tole = $formData['bipakshya_sastha_tole'] ?? '';
                    $data->bipakshya_sastha_phone = $formData['bipakshya_sastha_phone'] ?? '';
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
        $bipakshya = BiPakshya::find($id);
        return view('bipakshya/edit', [
            'addmudda' => $bipakshya,
            'addmudda' => BiPakshya::where('status', true),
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
        $update = BiPakshya::findOrFail($id);

        DB::beginTransaction();
        try {
            $update = BiPakshya::findOrFail($id);

            // $municipalityPakshya = LocationMunicipality::find($request->pakshya_municipality);
            // $municipalityPakshyaSastha = LocationMunicipality::find($request->pakshya_sastha_municipality);

            $update::update([
                'case_prakar' => $request->case_prakar,
                'bipakshya_prakar' => $request->bipakshya_prakar,
                'bipakshya_full_name' => $request->bipakshya_full_name,
                'bipakshya_age' => $request->bipakshya_age,
                'bipakshya_phone' => $request->bipakshya_phone,
                'bipakshya_municipality' => $request->bipakshya_municipality,
                // 'pakshya_province' => $municipalityPakshya->state_id,
                // 'pakshya_district' => $municipalityPakshya->district_id,
                'bipakshya_ward' => $request->bipakshya_ward,
                'bipakshya_tole' => $request->bipakshya_tole,
                'bipakshya_father_name' => $request->bipakshya_father_name,
                'bipakshya_bajeko_name' => $request->bipakshya_bajeko_name,
                'bipakshya_citizenship_no' => $request->bipakshya_citizenship_no,
                'bipakshya_NagariktaJari_Miti' => $request->bipakshya_NagariktaJari_Miti,
                'bipakshya_Nagariktajari_jilla' => $request->bipakshya_Nagariktajari_jilla,
                'bipakshya_sastha_name' => $request->bipakshya_sastha_name,
                'bipakshya_sastha_darta_no' => $request->bipakshya_sastha_darta_no,
                'bipakshya_sastha_darta_miti' => $request->bipakshya_sastha_darta_miti,
                'bipakshya_sastha_darta_karyelaye' => $request->bipakshya_sastha_darta_karyelaye,
                'bipakshya_sastha_municipality' => $request->bipakshya_sastha_municipality,
                // 'pakshya_sastha_province' => $municipalityPakshyaSastha->state_id,
                // 'pakshya_sastha_district' => $municipalityPakshyaSastha->district_id,
                'bipakshya_sastha_ward' => $request->bipakshya_sastha_ward,
                'bipakshya_sastha_tole' => $request->bipakshya_sastha_tole,
                'bipakshya_sastha_phone' => $request->bipakshya_sastha_phone,

            ]);

            $response = response([
                'status' => 'success',
                'message' => 'Mudda Bipakshya updated successfully',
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
        $data = BiPakshya::find($id);
        $data->update([
            'status' => false
        ]);
        return response([
            'status' => 'success',
            'message' => 'Delete Success',
            'redirectUrl' => url()->previous(),
        ]);
    }
    public function biPakshyaList()
    {
        return view('bipakshya/index', [
            'pakshyamudda' => BiPakshya::where('status', true)->orderBy('created_at', 'desc')->paginate(10),

        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AddMudda;
use App\Models\LocationDistrict;
use App\Models\LocationTole;
use App\Models\LocationMunicipality;
use App\Models\LocationState;
use App\Models\Pakshya;
use App\Models\Setup;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AddMuddaController extends Controller
{

    public function index()
    {

        return view('addMudda/addmudda', [
            'states' => LocationState::get(['id', 'name']),
            'district' => LocationDistrict::get(['id', 'name']),
            'municipality' => LocationMunicipality::with('district', 'state')->get(),
            'districts' => LocationDistrict::get(),
            'addmudda' => AddMudda::where('status', true)->orderBy('created_at', 'desc')->paginate(10),
            'aarthik_barsha' => Setup::where('type', 'आर्थिक बर्ष')->get(['id', 'value', 'value_nep']),
            'bisaye' => Setup::where('type', 'विषय')->get(['id', 'value_nep']),
            'muddako_stithi' => Setup::where('type', 'मुद्दाकाे स्तिथि')->get(['id', 'value_nep']),
            'muddako_kisim' => Setup::where('type', 'मुद्दाकाे किसिम')->get(['id', 'value_nep']),
            'ward' => Setup::where('type', 'वार्ड')->get(['id', 'value_nep']),

        ]);

    }


    public function create()
    {
        //
    }

    public function muddaList()
    {
        return view ('addMudda/detailsMudda',[
            'list' => AddMudda::where('status', true)->orderBy('created_at', 'desc')->paginate(10),
        ]);
    }


    public function store(Request $request)
    {

        DB::beginTransaction();
        try {

            // dd($request->pakshy_municipality);

            AddMudda::create([

                'aarthik_barsha' => $request->aarthik_barsha,
                'darta_miti' => $request->darta_miti,
                'darta_number' => $request->darta_number,
                'muddako_kisim' => $request->muddako_kisim,
                'bisaye' => $request->bisaye,
                'ward' => $request->ward,
                'fiscal_year' => currentFiscalYear(),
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


    public function show($id)
    {
        return view('addMudda/viewMudda',[
            'show' => AddMudda:: where('status',true)
        ]);
    }


    public function edit($id)
    {

        $mudda = AddMudda::find($id);
        return view('addMudda/addMuddaEdit', [
            'muddas' => $mudda,
            'addmudda' => AddMudda::where('status', true),
            'states' => LocationState::get(['id', 'name']),
            'district' => LocationDistrict::get(['id', 'name']),
            'municipality' => LocationMunicipality::with('district', 'state')->get(),
            'districts' => LocationDistrict::get(),
        ]);
    }


    public function update(Request $request, $id)
    {
        $update = AddMudda::findOrFail($id);

        DB::beginTransaction();
        try {

            $update->update([
                'aarthik_barsha' => $request->aarthik_barsha,
                'darta_miti' => $request->darta_miti,
                'darta_number' => $request->darta_number,
                'muddako_kisim' => $request->muddako_kisim,
                'bisaye' => $request->bisaye,
                'ward' => $request->ward,
                'fiscal_year' => currentFiscalYear()

            ]);

            $response = response([
                'status' => 'success',
                'message' => 'Apanga Form updated Successfully',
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


    public function destroy($id)
    {
        $data = AddMudda::find($id);
        $data->update([
            'status' => false
        ]);
        return response([
            'status' => 'success',
            'message' => 'Delete Success',
            'redirectUrl' => url()->previous(),
        ]);
    }

    public function pakshyacreate(Request $request, $details_id)
    {
        return view('pakshya/pakshya', [
            'states' => LocationState::get(['id', 'name']),
            'district' => LocationDistrict::get(['id', 'name']),
            'municipality' => LocationMunicipality::with('district', 'state')->get(),
            'districts' => LocationDistrict::get(),
            'pakshyamudda' => Pakshya::where('status', true)->orderBy('created_at', 'desc')->paginate(1),
            'id' => $details_id,           
            'bekti' => Pakshya::where('pakshya_prakar', 'व्यक्ति')->orderBy('created_at', 'desc')->paginate(2),
            'sastha' => Pakshya::where('pakshya_prakar', 'संस्था')->orderBy('created_at', 'desc')->paginate(2),
        ]);
    }

    public function PakshyaStore(Request $request)
    {


        DB::beginTransaction();
        try {
            $parameters = $request->route()->parameters();
            $details_id = $parameters['details_id'];
            // $municipalityPakshya = LocationMunicipality::find($request->pakshya_municipality);
            // $municipalityPakshyaSastha = LocationMunicipality::find($request->pakshya_sastha_municipality);

            // ]);

            // multiple forms and pakshya entry
            // dd($request->pakshya_prakar);
            if ($request->has('formData') && is_array($request->formData)) {
                // foreach ($request->formData as $formData) {
                //     $this->validate(
                //         $formData,
                //         [
                //             // 'pakshya_full_name' => 'required',

                //         ]
                //     );
                // }

                foreach ($request->formData as $formData) {
                    // dd($formData);
                    $data = new Pakshya();
                    $data->pakshya_prakar = $formData['pakshya_prakar'] ?? '';
                    $data->nibedan_id = $details_id;
                    $data->case_prakar = $formData['case_prakar'] ?? '';
                    $data->pakshya_full_name = $formData['pakshya_full_name'] ?? '';
                    $data->pakshya_age = $formData['pakshya_age'] ?? 0;
                    $data->pakshya_phone = $formData['pakshya_phone'] ?? '';
                    $data->pakshya_municipality = $formData['pakshya_municipality'] ?? '';
                    $data->pakshya_ward = $formData['pakshya_ward'] ?? '';
                    $data->pakshya_tole = $formData['pakshya_tole'] ?? '';
                    $data->pakshya_father_name = $formData['pakshya_father_name'] ?? '';
                    $data->pakshya_bajeko_name = $formData['pakshya_bajeko_name'] ?? '';
                    $data->pakshya_citizenship_no = $formData['pakshya_citizenship_no'] ?? '';
                    $data->pakshya_NagariktaJari_Miti = $formData['pakshya_NagariktaJari_Miti'] ?? '';
                    $data->pakshya_Nagariktajari_jilla = $formData['pakshya_Nagariktajari_jilla'] ?? '';
                    $data->pakshya_sastha_name = $formData['pakshya_sastha_name'] ?? '';
                    $data->pakshya_sastha_darta_no = $formData['pakshya_sastha_darta_no'] ?? '';
                    $data->pakshya_sastha_darta_miti = $formData['pakshya_sastha_darta_miti'] ?? '';
                    $data->pakshya_sastha_darta_karyelaye = $formData['pakshya_sastha_darta_karyelaye'] ?? '';
                    $data->pakshya_sastha_municipality = $formData['pakshya_sastha_municipality'] ?? '';
                    $data->pakshya_sastha_ward = $formData['pakshya_sastha_ward'] ?? '';
                    $data->pakshya_sastha_tole = $formData['pakshya_sastha_tole'] ?? '';
                    $data->pakshya_sastha_phone = $formData['pakshya_sastha_phone'] ?? '';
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
    public function pakshyaEdit($id)
    {

        $pakshya = Pakshya::find($id);
        return view('pakshya/edit', [
            'addmudda' => $pakshya,
            'addmudda' => Pakshya::where('status', true),
            'states' => LocationState::get(['id', 'name']),
            'district' => LocationDistrict::get(['id', 'name']),
            'municipality' => LocationMunicipality::with('district', 'state')->get(),
            'districts' => LocationDistrict::get(),
        ]);
    }


    public function pakshyaUpdate(Request $request, $details_id, $id)
    {
        $update = Pakshya::findOrFail($id);

        DB::beginTransaction();
        try {
            $update = Pakshya::findOrFail($id);

            $municipalityPakshya = LocationMunicipality::find($request->pakshya_municipality);
            $municipalityPakshyaSastha = LocationMunicipality::find($request->pakshya_sastha_municipality);

            $update::update([
                'case_prakar' => $request->case_prakar,
                'pakshya_prakar' => $request->pakshya_prakar,
                'pakshya_full_name' => $request->pakshya_full_name,
                'pakshya_age' => $request->pakshya_age,
                'pakshya_phone' => $request->pakshya_phone,
                'pakshya_municipality' => $request->pakshya_municipality,
                'pakshya_province' => $municipalityPakshya->state_id,
                'pakshya_district' => $municipalityPakshya->district_id,
                'pakshya_ward' => $request->pakshya_ward,
                'pakshya_tole' => $request->pakshya_tole,
                'pakshya_father_name' => $request->pakshya_father_name,
                'pakshya_bajeko_name' => $request->pakshya_bajeko_name,
                'pakshya_citizenship_no' => $request->pakshya_citizenship_no,
                'pakshya_NagariktaJari_Miti' => $request->pakshya_NagariktaJari_Miti,
                'pakshya_Nagariktajari_jilla' => $request->pakshya_Nagariktajari_jilla,
                'pakshya_sastha_name' => $request->pakshya_sastha_name,
                'pakshya_sastha_darta_no' => $request->pakshya_sastha_darta_no,
                'pakshya_sastha_darta_miti' => $request->pakshya_sastha_darta_miti,
                'pakshya_sastha_darta_karyelaye' => $request->pakshya_sastha_darta_karyelaye,
                'pakshya_sastha_municipality' => $request->pakshya_sastha_municipality,
                'pakshya_sastha_province' => $municipalityPakshyaSastha->state_id,
                'pakshya_sastha_district' => $municipalityPakshyaSastha->district_id,
                'pakshya_sastha_ward' => $request->pakshya_sastha_ward,
                'pakshya_sastha_tole' => $request->pakshya_sastha_tole,
                'pakshya_sastha_phone' => $request->pakshya_sastha_phone,

            ]);

            $response = response([
                'status' => 'success',
                'message' => 'Mudda Pakshya updated successfully',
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

    public function pakashyaDestroy($id)
    {
        $data = Pakshya::find($id);
        $data->update([
            'status' => false
        ]);
        return response([
            'status' => 'success',
            'message' => 'Delete Success',
            'redirectUrl' => url()->previous(),
        ]);
    }

    public function PakshyaList()
    {
        return view('pakshya/index', [
            'pakshyamudda' => Pakshya::where('status', true)->orderBy('created_at', 'desc')->paginate(10),

        ]);
    }
}

@extends('main')
@section('body')

<div class="container">
    <div class="row justify-content-center mt-2">
        <div class="col-md-10">
            <div class="card">
                <div class="card-body">
                    <div>
                        <form action='{{url("dates/$id/files/store")}}' method="POST" enctype="multipart/form-data">
                            @csrf
                            <h4>निवेदन मितिहरू</h4>
                            <hr>
                            <div class="row">
                                <div class="col-md-4" id="tarekhMiti">
                                    <button type="button" class="btn btn-success btn-sm addbtn" id="appendTarekh" onclick="create_row('addTarekh')">Add</button><br>
                                    <label for="tarekh_miti"><b>तारेख मिति</b></label>
                                    <div class="">
                                        <input class="form-control" type="text" name="tarekh_miti" id="tarekh_miti" value="" placeholder="तारेख मिति">
                                    </div>
                                    <br>
                                    <div class="form-group row" id="addTarekh">

                                    </div>
                                    <br>
                                </div>

                                <div class="col-md-4" id="myadJari">
                                    <button type="button" class="btn btn-success btn-sm addbtn" id="appendMyadJari" onclick="create_row('addMyadJari')">Add</button><br>
                                    <label for="myad_jari_miti"><b>म्याद जारी मिति</b></label>
                                    <div class="">
                                        <input class="form-control" type="text" name="myad_jari_miti" id="myad_jari_miti" value="" placeholder="म्याद जारी मिति">
                                    </div>
                                    <br>
                                    <div class="form-group row" id="addMyadJari">

                                    </div>
                                    <br>
                                </div>

                                <div class="col-md-4" id="myadBujheko">
                                    <button type="button" class="btn btn-success btn-sm addbtn" id="appendMyadBujheko" onclick="create_row('addMyadBujheko')">Add</button><br>
                                    <label for="myad_bujheko_miti"><b>म्याद बुझेकाे मिति</b></label>
                                    <div class="">
                                        <input class="form-control" type="text" name="myad_bujheko_miti" id="myad_bujheko_miti" value="" placeholder="म्याद बुझेकाे मिति">
                                    </div>
                                    <br>
                                    <div class="form-group row" id="addMyadBujheko">

                                    </div>
                                    <br>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4" id="pesiMiti">
                                    <button type="button" class="btn btn-success btn-sm addbtn" id="appendPesiMiti" onclick="create_row('addPesiMiti')">Add</button><br>
                                    <label for="pesi_miti"><b>पेसी मिति</b></label>
                                    <div class="">
                                        <input class="form-control" type="text" name="pesi_miti" id="pesi_miti" value="" placeholder="पेसी मिति">
                                    </div>
                                    <br>
                                    <div class="form-group row" id="addPesiMiti">

                                    </div>
                                    <br>
                                </div>
                                <div class="col-md-4" id="faisalaMiti">
                                    <button type="button" class="btn btn-success btn-sm addbtn" id="appendFaisalaMiti" onclick="create_row('addFaisalaMiti')">Add</button><br>
                                    <label for="faisala_miti"><b>फैसला मिति</b></label>
                                    <div class="">
                                        <input class="form-control" type="text" name="faisala_miti" id="faisala_miti" value="" placeholder="फैसला मिति">
                                    </div>
                                    <br>
                                    <div class="form-group row" id="addFaisalaMiti">

                                    </div>
                                    <br>
                                </div>
                            </div>
                            <h4>निवेदन फाइलहरू</h4>
                            <hr>
                            <div class="row">
                                <div class="col-md-4" id="nibedanWaris">
                                    <button type="button" class="btn btn-success btn-sm addbtn" id="appendNibedanWaris" onclick="create_row('addNibedanWaris')">Add</button><br>
                                    <label for="nibedan_baris"><b>निवेदन वारिस</b></label>
                                    <input class="form-control" type="file" name="nibedan_baris" id="nibedan_baris" value="" placeholder="निवेदन वारिस">
                                    <br>
                                    <div class="form-group row" id="addNibedanWaris">
                                    </div>
                                    <br>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4" id="nagariktaPratilipi">
                                    <button type="button" class="btn btn-success btn-sm addbtn" id="appendNagariktaPratilipi" onclick="create_row('addNagariktaPratilipi')">Add</button><br>
                                    <label for="nagariktako_pratilipi"><b>नागरिकताकाे प्रतिलिपी</b></label>
                                    <input class="form-control" type="file" name="nagariktako_pratilipi" id="nagariktako_pratilipi" value="" placeholder="नागरिकताकाे प्रतिलिपी">
                                    <br>
                                    <div class="form-group row" id="addNagariktaPratilipi">

                                    </div>
                                    <br>
                                </div>
                            </div>
                            <div class="submit row">
                                <div class="col-md-4">
                                    <button class="btn btn-info submit" type="submit">सेभ गर्नुहाेस्</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('dateAndfiles.index')
@endsection
@include('dateAndfiles.script')
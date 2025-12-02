@extends('main')
<style>
    label {
        margin-bottom: 10px !important;
    }

    .row div {
        margin-bottom: 10px !important;
    }
</style>
@section('body')
<div class="container">
    <div class="row justify-content-center mt-2">
        <div class="col-md-10">
            <div class="card">
                <div class="card-body">
                    <div>
                        <form action='{{url("addmudda/$id/bipakshya/store")}}' method="post" enctype="multipart/form-data" id="pakshyaForm">
                            @csrf
                            <h3>विपक्ष/निवेदनकाे विवरण</h3>
                            <hr>
                            <!-- <div class="form-group row" id="selectPakshya" onclick="clickpakshya(event)">
                            </div> -->

                            <div >
                            <span id="addto" class="addto">
                                
                            </span>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-success btn-sm addbtn" onclick="add_row('#addto')">Add</button>
                                    <label for="bipakshya_prakar"><b>थप्नुहाेस्</b></label>

                                </div>
                            </div>
                            <div class="submit row">
                                <div class="col-md-4">
                                    <button class="btn btn-info submit" type="submit" onsubmit="submitForm();">सेभ गर्नुहाेस्</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('bipakshya.index')
@section('script')
<style>
    .bipakshya_company {
        display: none;
    }
</style>
<script src="https://unpkg.com/nepali-date-picker@2.0.1/dist/jquery.nepaliDatePicker.min.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://unpkg.com/nepali-date-picker@2.0.1/dist/nepaliDatePicker.min.css" crossorigin="anonymous" />

<script>
    let count = 0;
    //toggle function for pakshya
    function changeType(element, type) {

        var selectedStand = $(element).val();
        var company = $(element).parent().parent().find("." + type + "_company")
        var person = $(element).parent().parent().find("." + type + "_person")
        if (selectedStand == "व्यक्ति") {
            company.hide();
            person.show();
        } else if (selectedStand == "संस्था") {
            company.show();
            person.hide();
        }
    }

    add_row("#addto")


    function add_row(append_to) {
        let form_row = `<div class="form-group row" id="bipakshya">
                                 <div> 
                                    <button type="button" class="btn btn-danger btn-sm removebtn" onclick="remove_tr(this)" id="delete">Delete</button>
                                 </div>

                                 <div>
                                    <input type="hidden" name="formData[${count}][case_prakar]" value="विपक्ष">
                                 </div>
                                 
                                <div class="col-md-3">
                                    <label for="bipakshya_prakar">प्रकार</label>
                                    <select class="form-control add" name="formData[${count}][bipakshya_prakar]" onchange="changeType(this,'bipakshya')">
                                        <option value="व्यक्ति">व्यक्ति</option>
                                        <option value="संस्था">संस्था</option>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <div class="row bipakshya_person">
                                        <div class="col-md-6">
                                            <label for="bipakshya_prakar">पुरा नाम</label>
                                            <input class="form-control" type="text" name="formData[${count}][bipakshya_full_name]" id="bipakshya_full_name" value="" placeholder="पुरा नाम">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="bipakshya_age">उमेर</label>
                                            <input class="form-control" type="number" name="formData[${count}][bipakshya_age]" id="bipakshya_age" value="" placeholder="उमेर">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="bipakshya_phone">फाेन नम्बर</label>
                                            <input class="form-control" type="text" name="formData[${count}][bipakshya_phone]" id="bipakshya_phone" value="" placeholder="फाेन नम्बर">
                                        </div>
                                        <div class="col-md-5">
                                            <label for="bipakshya_municipality">ठेगाना</label>
                                            <select class="form-control custom-select" id="bipakshya_municipality" name="formData[${count}][bipakshya_municipality]" size="1" style="margin-bottom: 10px;width:100%;">
                                                <option selected value="">Select</option>
                                                @forelse($municipality as $muni)
                                                <option value="{{ $muni->id }}">{{$muni->name_np}}
                                                    ({{ $muni->district->name_np}}{{ $muni->state->name_np }})
                                                </option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="bipakshya_ward">वार्ड</label>
                                            <input type="text" class="form-control  wardselect" id="bipakshya_ward" name="formData[${count}][bipakshya_ward]" value="" placeholder=" please enter your ward number">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="bipakshya_tole">टाेल</label>
                                            <input class="form-control" type="text" name="formData[${count}][bipakshya_tole]" id="bipakshya_tole" value="" placeholder="टाेल">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="bipakshya_father_name">बाबुकाे नाम</label>
                                            <input class="form-control" type="text" name="formData[${count}][bipakshya_father_name]" id="bipakshya_father_name" lue="" placeholder="बाबुकाे नाम">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="bipakshya_bajeko_name">बाजेकाे नाम</label>
                                            <input class="form-control" type="text" name="formData[${count}][bipakshya_bajeko_name]" id="bipakshya_bajeko_name" value="" placeholder="बाजेकाे नाम">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="bipakshya_citizenship_no">नागरिकता नम्बर</label>
                                            <input class="form-control" type="text" name="formData[${count}][bipakshya_citizenship_no]" id="bipakshya_citizenship_no" value="" placeholder="नागरिकता नम्बर">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="bipakshya_Nagariktajari_jilla">नागरिकता जारी जिल्ला</label>
                                            <select type="text" id="bipakshya_Nagariktajari_jilla" class="form-control" name="formData[${count}][bipakshya_Nagariktajari_jilla]">
                                                <option value="">Select</option>
                                                @forelse($districts as $dist)
                                                <option value="{{ $dist->id }}">{{$dist->name_np}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="bipakshya_NagariktaJari_Miti">नागरिकता जारी मिति</label>
                                            <input class="form-control" type="text" name="formData[${count}][bipakshya_NagariktaJari_Miti]" id="bipakshya_NagariktaJari_Miti" value="" placeholder="नागरिकता जारी मिति">
                                        </div>
                                    </div>
                                    <div class="row bipakshya_company">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="bipakshya_sastha_name">नाम</label>
                                                <input type="text" class="form-control" id="bipakshya_sastha_name" name="formData[${count}][bipakshya_sastha_name]" value="" placeholder="नाम">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="bipakshya_sastha_darta_no">दर्ता नम्बर</label>
                                                <input type="text" class="form-control" id="bipakshya_sastha_darta_no" name="formData[${count}][bipakshya_sastha_darta_no]" value="" placeholder="दर्ता नम्बर">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="bipakshya_sastha_darta_miti">दर्ता मिति</label>
                                                <input type="text" class="form-control" id="bipakshya_sastha_darta_miti" name="formData[${count}][bipakshya_sastha_darta_miti]" value="" placeholder="दर्ता मिति">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="bipakshya_sastha_darta_karyelaye">दर्ता कार्यलय</label>
                                                <input type="text" class="form-control" id="bipakshya_sastha_darta_karyelaye" name="formData[${count}][bipakshya_sastha_darta_karyelaye]" value="" placeholder="दर्ता कार्यलय">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="bipakshya_sastha_municipality">ठेगाना</label>
                                                <select class="form-control custom-select" id="bipakshya_sastha_municipality" name="formData[${count}][bipakshya_sastha_municipality]" size="1" style="margin-bottom: 10px;width:100%;">
                                                    <option selected value="">Select</option>
                                                    @forelse($municipality as $muni)
                                                    <option value="{{ $muni->id }}">{{$muni->name_np}}
                                                        ({{ $muni->district->name_np}}{{ $muni->state->name_np }})
                                                    </option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="bipakshya_sastha_tole">टाेल</label>
                                                <input type="text" class="form-control" id="bipakshya_sastha_tole" name="formData[${count}][bipakshya_sastha_tole]" value="" placeholder="टाेल">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="bipakshya_sastha_ward">वार्ड</label>
                                                <input type="text" class="form-control  wardselect" id="bipakshya_sastha_ward" name="formData[${count}][bipakshya_sastha_ward]" value="" placeholder=" please enter your ward number">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="bipakshya_sastha_phone">फाेन नंबर</label>
                                                <input type="text" class="form-control" id="bipakshya_sastha_phone" name="formData[${count}][bipakshya_sastha_phone]" value="" placeholder="फाेन नंबर">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>`
        $(append_to).append(form_row);
        count++;
    }

    function remove_tr(This) {
        if (This.closest('span').childElementCount == 1) {
            alert("You don't have premission to delete this!!")
        } else {
            This.closest('#bipakshya').remove();
        }
    }

    // function remove_tr(This) {

    //     This.closest('#bipakshya').remove();
    // }
    
</script>
<script>
    $("#bipakshya").change(function(el) {
        var selectedStand = $(el.target).val();
        // console.log("value", selectedStand)
        if (selectedStand === "व्यक्ति") {
            $("#bipakshya_person").submit();
        } else if (selectedStand === "संस्था") {
            $("#bipakshya_company").submit();
        }
    });
</script>
@include('location.location_management')
@endsection
@endsection
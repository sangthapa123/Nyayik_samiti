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
                        <form action="{{url('addmudda/$detail->id/sambandhit/store')}}" method="post" enctype="multipart/form-data" id="SambandhitForm">
                            @csrf
                            <h3>सम्बन्धित/निवेदनकाे विवरण</h3>
                            <hr>
                            <!-- <div class="form-group row" id="selectSambandhit" onclick="clicksambandhit(event)">
                            </div> -->

                            <div>
                                <span id="addto" class="addto">

                                </span>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-success btn-sm addbtn" onclick="add_row('#addto')">Add</button>
                                    <label for="sambandhit_prakar"><b>थप्नुहाेस्</b></label>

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
@include('sambandhit.index')
@section('script')
<style>
    .sambandhit_company {
        display: none;
    }
</style>
<script src="https://unpkg.com/nepali-date-picker@2.0.1/dist/jquery.nepaliDatePicker.min.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://unpkg.com/nepali-date-picker@2.0.1/dist/nepaliDatePicker.min.css" crossorigin="anonymous" />

<script>
        let count = 0;
    //toggle function for sambandhit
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
        let form_row = `<div class="form-group row" id="sambandhit">
                                 <div> 
                                    <button type="button" class="btn btn-danger btn-sm removebtn" onclick="remove_tr(this)" id="delete">Delete</button>
                                 </div>

                                 <div>
                                    <input type="hidden" name="formData[${count}][case_prakar]" value="सम्बन्धित">
                                 </div>
                                 
                                <div class="col-md-3">
                                    <label for="sambandhit_prakar">प्रकार</label>
                                    <select class="form-control add" name="formData[${count}][sambandhit_prakar]" onchange="changeType(this,'sambandhit')">
                                        <option value="व्यक्ति">व्यक्ति</option>
                                        <option value="संस्था">संस्था</option>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <div class="row sambandhit_person">
                                        <div class="col-md-6">
                                            <label for="sambandhit_prakar">पुरा नाम</label>
                                            <input class="form-control" type="text" name="formData[${count}][sambandhit_full_name]" id="sambandhit_full_name" value="" placeholder="पुरा नाम">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="sambandhit_age">उमेर</label>
                                            <input class="form-control" type="number" name="formData[${count}][sambandhit_age]" id="sambandhit_age" value="" placeholder="उमेर">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="sambandhit_phone">फाेन नम्बर</label>
                                            <input class="form-control" type="text" name="formData[${count}][sambandhit_phone]" id="sambandhit_phone" value="" placeholder="फाेन नम्बर">
                                        </div>
                                        <div class="col-md-5">
                                            <label for="sambandhit_municipality">ठेगाना</label>
                                            <select class="form-control custom-select" id="sambandhit_municipality" name="formData[${count}][sambandhit_municipality]" size="1" style="margin-bottom: 10px;width:100%;">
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
                                            <label for="sambandhit_ward">वार्ड</label>
                                            <input type="text" class="form-control  wardselect" id="sambandhit_ward" name="formData[${count}][sambandhit_ward]" value="" placeholder=" please enter your ward number">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="sambandhit_tole">टाेल</label>
                                            <input class="form-control" type="text" name="formData[${count}][sambandhit_tole]" id="sambandhit_tole" value="" placeholder="टाेल">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="sambandhit_father_name">बाबुकाे नाम</label>
                                            <input class="form-control" type="text" name="formData[${count}][sambandhit_father_name]" id="sambandhit_father_name" lue="" placeholder="बाबुकाे नाम">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="sambandhit_bajeko_name">बाजेकाे नाम</label>
                                            <input class="form-control" type="text" name="formData[${count}][sambandhit_bajeko_name]" id="sambandhit_bajeko_name" value="" placeholder="बाजेकाे नाम">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="sambandhit_citizenship_no">नागरिकता नम्बर</label>
                                            <input class="form-control" type="text" name="formData[${count}][sambandhit_citizenship_no]" id="sambandhit_citizenship_no" value="" placeholder="नागरिकता नम्बर">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="sambandhit_Nagariktajari_jilla">नागरिकता जारी जिल्ला</label>
                                            <select type="text" id="sambandhit_Nagariktajari_jilla" class="form-control" name="formData[${count}][sambandhit_Nagariktajari_jilla]">
                                                <option value="">Select</option>
                                                @forelse($districts as $dist)
                                                <option value="{{ $dist->id }}">{{$dist->name_np}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="sambandhit_NagariktaJari_Miti">नागरिकता जारी मिति</label>
                                            <input class="form-control" type="text" name="formData[${count}][sambandhit_NagariktaJari_Miti]" id="sambandhit_NagariktaJari_Miti" value="" placeholder="नागरिकता जारी मिति">
                                        </div>
                                    </div>
                                    <div class="row sambandhit_company">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="sambandhit_sastha_name">नाम</label>
                                                <input type="text" class="form-control" id="sambandhit_sastha_name" name="formData[${count}][sambandhit_sastha_name]" value="" placeholder="नाम">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="sambandhit_sastha_darta_no">दर्ता नम्बर</label>
                                                <input type="text" class="form-control" id="sambandhit_sastha_darta_no" name="formData[${count}][sambandhit_sastha_darta_no]" value="" placeholder="दर्ता नम्बर">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="sambandhit_sastha_darta_miti">दर्ता मिति</label>
                                                <input type="text" class="form-control" id="sambandhit_sastha_darta_miti" name="formData[${count}][sambandhit_sastha_darta_miti]" value="" placeholder="दर्ता मिति">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="sambandhit_sastha_darta_karyelaye">दर्ता कार्यलय</label>
                                                <input type="text" class="form-control" id="sambandhit_sastha_darta_karyelaye" name="formData[${count}][sambandhit_sastha_darta_karyelaye]" value="" placeholder="दर्ता कार्यलय">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="sambandhit_sastha_municipality">ठेगाना</label>
                                                <select class="form-control custom-select" id="sambandhit_sastha_municipality" name="formData[${count}][sambandhit_sastha_municipality]" size="1" style="margin-bottom: 10px;width:100%;">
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
                                                <label for="sambandhit_sastha_tole">टाेल</label>
                                                <input type="text" class="form-control" id="sambandhit_sastha_tole" name="formData[${count}][sambandhit_sastha_tole]" value="" placeholder="टाेल">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="sambandhit_sastha_ward">वार्ड</label>
                                                <input type="text" class="form-control  wardselect" id="sambandhit_sastha_ward" name="formData[${count}][sambandhit_sastha_ward]" value="" placeholder=" please enter your ward number">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="sambandhit_sastha_phone">फाेन नंबर</label>
                                                <input type="text" class="form-control" id="sambandhit_sastha_phone" name="formData[${count}][sambandhit_sastha_phone]" value="" placeholder="फाेन नंबर">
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
            This.closest('#sambandhit').remove();
        }
    }
    // function remove_tr(This) {

    //     This.closest('#sambandhit').remove();
    // }
</script>
<script>
    $("#sambandhit").change(function(el) {
        var selectedStand = $(el.target).val();
        console.log("value",selectedStand)
        if (selectedStand === "व्यक्ति") {
            $("#sambandhit_person").submit();
        }
        else if (selectedStand === "संस्था") {
            $("#sambandhit_company").submit();
        }
    });

</script>
@include('location.location_management')
@endsection
@endsection
@section('script')
<style>
    .pakshya_company {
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
        let form_row = `<div class="form-group row" id="pakshya">
                                 <div> 
                                    <button type="button" class="btn btn-danger btn-sm removebtn" onclick="remove_tr(this)" id="delete">Delete</button>
                                 </div>

                                 <div>
                                    <input type="hidden" name="formData[${count}][case_prakar]" value="पक्ष">
                                 </div>
                                 
                                <div class="col-md-3">
                                    <label for="pakshya_prakar">प्रकार</label>
                                    <select class="form-control add" name="formData[${count}][pakshya_prakar]" onchange="changeType(this,'pakshya')">
                                        <option value="व्यक्ति">व्यक्ति</option>
                                        <option value="संस्था">संस्था</option>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <div class="row pakshya_person">
                                        <div class="col-md-6">
                                            <label for="pakshya_prakar">पुरा नाम</label>
                                            <input class="form-control" type="text" name="formData[${count}][pakshya_full_name]" id="pakshya_full_name" value="" placeholder="पुरा नाम">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="pakshya_age">उमेर</label>
                                            <input class="form-control" type="number" name="formData[${count}][pakshya_age]" id="pakshya_age" value="" placeholder="उमेर">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="pakshya_phone">फाेन नम्बर</label>
                                            <input class="form-control" type="text" name="formData[${count}][pakshya_phone]" id="pakshya_phone" value="" placeholder="फाेन नम्बर">
                                        </div>
                                        <div class="col-md-5">
                                            <label for="pakshya_municipality">ठेगाना</label>
                                            <select class="form-control custom-select" id="pakshya_municipality" name="formData[${count}][pakshya_municipality]" size="1" style="margin-bottom: 10px;width:100%;">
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
                                            <label for="pakshya_ward">वार्ड</label>
                                            <input type="text" class="form-control  wardselect" id="pakshya_ward" name="formData[${count}][pakshya_ward]" value="" placeholder=" please enter your ward number">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="pakshya_tole">टाेल</label>
                                            <input class="form-control" type="text" name="formData[${count}][pakshya_tole]" id="pakshya_tole" value="" placeholder="टाेल">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="pakshya_father_name">बाबुकाे नाम</label>
                                            <input class="form-control" type="text" name="formData[${count}][pakshya_father_name]" id="pakshya_father_name" lue="" placeholder="बाबुकाे नाम">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="pakshya_bajeko_name">बाजेकाे नाम</label>
                                            <input class="form-control" type="text" name="formData[${count}][pakshya_bajeko_name]" id="pakshya_bajeko_name" value="" placeholder="बाजेकाे नाम">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="pakshya_citizenship_no">नागरिकता नम्बर</label>
                                            <input class="form-control" type="text" name="formData[${count}][pakshya_citizenship_no]" id="pakshya_citizenship_no" value="" placeholder="नागरिकता नम्बर">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="pakshya_Nagariktajari_jilla">नागरिकता जारी जिल्ला</label>
                                            <select type="text" id="pakshya_Nagariktajari_jilla" class="form-control" name="formData[${count}][pakshya_Nagariktajari_jilla]">
                                                <option value="">Select</option>
                                                @forelse($districts as $dist)
                                                <option value="{{ $dist->id }}">{{$dist->name_np}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="pakshya_NagariktaJari_Miti">नागरिकता जारी मिति</label>
                                            <input class="form-control" type="text" name="formData[${count}][pakshya_NagariktaJari_Miti]" id="pakshya_NagariktaJari_Miti" value="" placeholder="नागरिकता जारी मिति">
                                        </div>
                                    </div>
                                    <div class="row pakshya_company">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="pakshya_sastha_name">नाम</label>
                                                <input type="text" class="form-control" id="pakshya_sastha_name" name="formData[${count}][pakshya_sastha_name]" value="" placeholder="नाम">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="pakshya_sastha_darta_no">दर्ता नम्बर</label>
                                                <input type="text" class="form-control" id="pakshya_sastha_darta_no" name="formData[${count}][pakshya_sastha_darta_no]" value="" placeholder="दर्ता नम्बर">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="pakshya_sastha_darta_miti">दर्ता मिति</label>
                                                <input type="text" class="form-control" id="pakshya_sastha_darta_miti" name="formData[${count}][pakshya_sastha_darta_miti]" value="" placeholder="दर्ता मिति">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="pakshya_sastha_darta_karyelaye">दर्ता कार्यलय</label>
                                                <input type="text" class="form-control" id="pakshya_sastha_darta_karyelaye" name="formData[${count}][pakshya_sastha_darta_karyelaye]" value="" placeholder="दर्ता कार्यलय">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="pakshya_sastha_municipality">ठेगाना</label>
                                                <select class="form-control custom-select" id="pakshya_sastha_municipality" name="formData[${count}][pakshya_sastha_municipality]" size="1" style="margin-bottom: 10px;width:100%;">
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
                                                <label for="pakshya_sastha_tole">टाेल</label>
                                                <input type="text" class="form-control" id="pakshya_sastha_tole" name="formData[${count}][pakshya_sastha_tole]" value="" placeholder="टाेल">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="pakshya_sastha_ward">वार्ड</label>
                                                <input type="text" class="form-control  wardselect" id="pakshya_sastha_ward" name="formData[${count}][pakshya_sastha_ward]" value="" placeholder=" please enter your ward number">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="pakshya_sastha_phone">फाेन नंबर</label>
                                                <input type="text" class="form-control" id="pakshya_sastha_phone" name="formData[${count}][pakshya_sastha_phone]" value="" placeholder="फाेन नंबर">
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
            This.closest('#pakshya').remove();
        }
    }
    // function remove_tr(This) {

    //     This.closest('#pakshya').remove();
    // }
</script>
<script>
    $("#pakshya").change(function(el) {
        var selectedStand = $(el.target).val();
        // console.log("value",selectedStand)   
        if (selectedStand === "व्यक्ति") {
            $("#pakshya_person").submit();
        }
        else if (selectedStand === "संस्था") {
            $("#pakshya_person").html('')
            $("#pakshya_company").submit();

        }
    });

</script>


@include('location.location_management')
@endsection
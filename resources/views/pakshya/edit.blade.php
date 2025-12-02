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
                <div class="card-header">
                    <span class="border" style="border:1px solid black;font-size:medium;margin-top: 10px;margin-bottom: -30px; float:right">
                    <button class="btn-md btn-success "><a href="">गृहपृष्ठ फर्कनुहाेस्</a></button>
                    </span>
                </div>
                <div class="card-body">
                    <div>
                        <form action="{{url('addmudda/{$detail->id}/pakshya/pakshya_store')}}" method="get" enctype="multipart/form-data" id="pakshyaForm" >
                        @csrf
                            <h3>पक्ष/निवेदनकाे विवरण</h3>
                            <hr>
                            <div class="form-group row" id="pakshya">
                                <div class="col-md-3">
                                    <label for="pakshya_prakar">प्रकार</label>
                                    <select class="form-control" name="pakshya_prakar" id=" pakshya_prakar" onchange="changeType()">
                                        <option value="selected">छान्नुहाेस्</option>
                                        <option value="व्यक्ति">व्यक्ति</option>
                                        <option value="संस्था">संस्था</option>
                                    </select>
                                </div>
                                <div class="col-md-9">
                                    <div class="row" id="personal">
                                        <div class="col-md-6">
                                            <label for="pakshya_prakar">पुरा नाम</label>
                                            <input class="form-control" type="text" name="pakshya_full_name" id="pakshya_full_name" value="" placeholder="पुरा नाम">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="pakshya_prakar">उमेर</label>
                                            <input class="form-control" type="number" name="pakshya_age" id="pakshya_age" value="" placeholder="उमेर">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="pakshya_prakar">फाेन नम्बर</label>
                                            <input class="form-control" type="text" name="pakshya_phone" id="pakshya_phone" value="" placeholder="फाेन नम्बर">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="pakshya_prakar">ठेगाना</label>
                                            <select class="form-control custom-select" id="pakshya_municipality" name="pakshya_municipality" size="1" style="margin-bottom: 10px;width:100%;">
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
                                            <select type="text" class="form-control  wardselect" id="pakshya_ward" name="pakshya_ward" value="" placeholder=" please enter your ward number">
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label for="pakshya_tole">टाेल</label>
                                            <input class="form-control" type="text" name="pakshya_tole" id="pakshya_tole" value="" placeholder="टाेल">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="pakshya_father_name">बाबुकाे नाम</label>
                                            <input class="form-control" type="text" name="pakshya_father_name" id="pakshya_father_name" lue="" placeholder="बाबुकाे नाम">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="pakshya_bajeko_name">बाजेकाे नाम</label>
                                            <input class="form-control" type="text" name="pakshya_bajeko_name" id="pakshya_bajeko_name" value="" placeholder="बाजेकाे नाम">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="pakshya_citizenship_no">नागरिकता नम्बर</label>
                                            <input class="form-control" type="text" name="pakshya_citizenship_no" id="pakshya_citizenship_no" value="" placeholder="नागरिकता नम्बर">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="pakshya_Nagariktajari_jilla">नागरिकता जारी जिल्ला</label>
                                            <!-- <input class="form-control" type="text" name="pakshya_Nagariktajari_jilla" id="pakshya_Nagariktajari_jilla" lue="" placeholder="नागरिकता जारी जिल्ला"> -->
                                            <select type="text" id="pakshya_Nagariktajari_jilla" class="form-control" name="pakshya_Nagariktajari_jilla">
                                                <option value="">Select</option>
                                                @forelse($districts as $dist)
                                                <option value="{{ $dist->id }}">{{$dist->name_np}}</option>
                                                @empty
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="pakshya_NagariktaJari_Miti">नागरिकता जारी मिति</label>
                                            <input class="form-control" type="text" name="pakshya_NagariktaJari_Miti" id="pakshya_NagariktaJari_Miti" value="" placeholder="नागरिकता जारी मिति">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="row" id="company">
                                            <div class="col-md-4">
                                                <label for="pakshya_sastha_name">नाम</label>
                                                <input type="text" class="form-control" id="pakshya_sastha_name" name="pakshya_sastha_name" value="" placeholder="नाम">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="pakshya_sastha_darta_no">दर्ता नम्बर</label>
                                                <input type="text" class="form-control" id="pakshya_sastha_darta_no" name="pakshya_sastha_darta_no" value="" placeholder="दर्ता नम्बर">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="pakshya_sastha_darta_miti">दर्ता मिति</label>
                                                <input type="text" class="form-control" id="pakshya_sastha_darta_miti" name="pakshya_sastha_darta_miti" value="" placeholder="दर्ता मिति">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="pakshya_sastha_darta_karyelaye">दर्ता कार्यलय</label>
                                                <input type="text" class="form-control" id="pakshya_sastha_darta_karyelaye" name="pakshya_sastha_darta_karyelaye" value="" placeholder="दर्ता कार्यलय">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="pakshya_sastha_municipality">ठेगाना</label>
                                                <select class="form-control custom-select" id="pakshya_sastha_municipality" name="pakshya_sastha_municipality" size="1" style="margin-bottom: 10px;width:100%;">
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
                                                <input type="text" class="form-control" id="pakshya_sastha_tole" name="pakshya_sastha_tole" value="" placeholder="टाेल">
                                            </div>
                                            <div class="col-md-4">
                                                <label for="pakshya_sastha_ward">वार्ड</label>
                                                <select type="text" class="form-control  wardselect" id="pakshya_sastha_ward" name="pakshya_sastha_ward" value="" placeholder=" please enter your ward number">
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="pakshya_sastha_phone">फाेन नंबर</label>
                                                <input type="text" class="form-control" id="pakshya_sastha_phone" name="pakshya_sastha_phone" value="" placeholder="फाेन नंबर">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-success btn-sm addbtn" id="add" onclick=" return confirm('you want to add an item?');" >Add</button>
                                    <label for="pakshya_prakar" ><b>थप्नुहाेस्</b></label>

                                </div>
                            </div>
                            <div id="addto" class="addto"></div>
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
    @include('layouts.script')
    @endsection

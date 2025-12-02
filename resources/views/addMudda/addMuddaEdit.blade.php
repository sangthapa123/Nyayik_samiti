@extends('main')
<style>
    label {
        margin-bottom: 10px !important;
    }

    .row div {
        margin-bottom: 15px !important;
    }
    
    
</style>
@section('body')
<div class="container p-2">
    <div class="row justify-content-center mt-2">
        <div class="col-md-10">
            <div class="card">

                <div class="card-body">
                    <form method="post" action="{{route('addMudda.update',$muddas->id)}}" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div class="border " style="border: 2px solid black;padding:10px; background: white">
                            <h3>निवेदनकाे विवरण</h3>
                            <hr>
                            <div class="row">
                                <div class="col-md-2">
                                    <label for="aarthik_barsha">अार्थिक बर्ष</label>
                                    <select name="aarthik_barsha" id="aarthik_barsha" class="form-control">
                                        <option value="२०७५/०७५" @if(old('aarthik_barsha')=='२०७५/०७५' ) selected @endif>२०७५/०७५</option>
                                        <option value="२०७५/०७६" @if(old('aarthik_barsha')=='२०७५/०७६' ) selected @endif>२०७५/०७६</option>
                                        <option value="२०७६/०७७" @if(old('aarthik_barsha')=='२०७६/०७७' ) selected @endif>२०७६/०७७</option>
                                        <option value="२०७७/०७८" @if(old('aarthik_barsha')=='२०७७/०७८' ) selected @endif>२०७७/०७८</option>
                                        <option value="२०७८/०७९" @if(old('aarthik_barsha')=='२०७८/०७९' ) selected @endif>२०७८/०७९</option>
                                        
                                    </select>
                                </div>

                                <div class="col-md-5">
                                    <label for="darta_miti_dekhi">दर्ता मिति</label>
                                    <input type="text" class="form-control" id="darta_miti" value="{{$muddas->darta_miti}}" name="darta_miti" placeholder="देखी">
                                </div>
                                <div class="col-md-5">
                                    <label class="" for="darta_miti">दर्ता नम्बर</label>
                                    <div class="row ">
                                        <div class="col-md-12 input-group">
                                            <select name="aarthik_barsha" id="aarthik_barsha" name="aarthik_barsha" class="form-control">
                                                <option value="२०७५/०७५" @if(old('aarthik_barsha')=='२०७५/०७५' ) selected @endif>२०७५/०७५</option>
                                                <option value="२०७५/०७५" @if(old('aarthik_barsha')=='२०७५/०७५' ) selected @endif>२०७५/०७५</option>
                                                <option value="२०७५/०७५" @if(old('aarthik_barsha')=='२०७५/०७५' ) selected @endif>२०७५/०७५</option>
                                                <option value="२०७५/०७५" @if(old('aarthik_barsha')=='२०७५/०७५' ) selected @endif>२०७५/०७५</option>
                                            </select>
                                            <input type="number" class="form-control" id="darta_number" value="{{$muddas->darta_number}}" name="darta_number" placeholder="दर्ता नम्बर">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="" for="muddako_kisim">मुद्दाकाे किसीम</label>
                                    <select name="muddako_kisim" id="muddako_kisim" class="form-control">
                                        <option value="Selected">Select</option>
                                        <option value="दफा ४७ उपदफा १" @if(old('muddako_kisim')==' दफा ४७ उपदफा १' ) selected @endif>दफा ४७ उपदफा १</option>
                                        <option value="दफा ४७ उपदफा २" @if(old('muddako_kisim')==' दफा ४७ उपदफा २' ) selected @endif>दफा ४७ उपदफा २</option>

                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="bisaye">बिषय <span style="color: red;">*</span></label>
                                    <select name="bisaye" id="bisaye" class="form-control">
                                        <option value="selected">Select</option>
                                        <option value="घर जग्गा विवाद" @if(old('bisaye')==' घर जग्गा विवाद' ) selected @endif>घर जग्गा विवाद</option>
                                        <option value="कर" @if(old('bisaye')=='कर' ) selected @endif>कर</option>
                                        <option value="रिट" @if(old('bisaye')=='रिट' ) selected @endif>रिट</option>

                                       
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="ward">वार्ड</label>
                                    <input type="text" class="form-control  wardselect" id="ward" name="ward" value="{{ $muddas->ward}}" placeholder=" please enter your ward number">
                                </div>
                            </div>
                        </div>
                        <div class="submit row">
                            <div class="col-md-4">
                                <button class="btn btn-info submit" type="submit">अपडेट गर्नुहाेस्</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>      
@include('layouts.script')          
@endsection

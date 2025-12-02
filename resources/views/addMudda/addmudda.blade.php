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
<div class="container p-2">
    <div class="row justify-content-center mt-2">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header"></div>


                <div class="card-body">
                    <form method="post" action="{{route('addMudda.store')}}" enctype="multipart/form-data">
                        @csrf
                        <div class="border " style="border: 2px solid black;padding:10px; background: white">
                            <h3>निवेदनकाे विवरण</h3>
                            <hr>
                            <div class="row">
                                <div class="col-md-2">
                                    <label for="aarthik_barsha">अार्थिक बर्ष</label>
                                    <select class="form-control custom-select" id="aarthik_barsha" name="aarthik_barsha" size="1">
                                        <option value="">Select</option>
                                        @forelse($aarthik_barsha as $aarthik)
                                        <option value="{{ $aarthik->id }}">{{ $aarthik->value_nep }} ({{ $aarthik->value }})
                                        </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>

                                <div class="col-md-5">
                                    <label for="darta_miti_dekhi">दर्ता मिति</label>
                                    <input type="text" class="form-control" id="darta_miti" value="" name="darta_miti" placeholder="देखी">
                                </div>
                                <div class="col-md-5">
                                    <label class="" for="darta_miti">दर्ता नम्बर</label>
                                    <div class="row ">
                                        <div class="col-md-12 input-group">
                                            <select name="aarthik_barsha" id="aarthik_barsha" name="aarthik_barsha" class="form-control">
                                                <option value="Selected">2077/078</option>
                                                <option value="2078/079">2078/079</option>
                                                <option value="2079/080">2079/080</option>
                                            </select>
                                            <input type="number" class="form-control" id="darta_number" value="" name="darta_number" placeholder="दर्ता नम्बर">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <label class="" for="muddako_kisim">मुद्दाकाे किसीम</label>
                                    <select name="muddako_kisim" id="muddako_kisim" class="form-control">
                                        <option value="">Select</option>
                                        @forelse($muddako_kisim as $muddako_kisim)
                                        <option value="{{ $muddako_kisim->id }}">{{ $muddako_kisim->value_nep }} ({{ $muddako_kisim->value }})
                                        </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="bisaye">बिषय <span style="color: red;">*</span></label>
                                    <select name="bisaye" id="bisaye" class="form-control">
                                        <option value="">Select</option>
                                        @forelse($bisaye as $bisaye)
                                        <option value="{{ $bisaye->id }}">{{ $bisaye->value_nep }} ({{ $bisaye->value }})
                                        </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="ward">वार्ड</label>
                                    <select type="text" class="form-control  wardselect" id="ward" name="ward" value="" placeholder=" please enter your ward number">
                                        <option value="">Select</option>
                                        @forelse($ward as $wards)
                                        <option value="{{ $wards->id }}">{{ $wards->value_nep }} ({{ $wards->value }})
                                        </option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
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
@include('addMudda.list')

@endsection

@section('script')
<link rel="stylesheet" href="{{public_asset('css/nepaliDatePicker.min.css')}}" />
<script src="{{public_asset('js/nepali.datepicker.js')}}"></script>

<script>
    //Nepali date picker
    $(document).ready(function() {
        $("#darta_miti").nepaliDatePicker({
            ndpYear: true,
            ndpMonth: true,
            ndpYearCount: 100,
            unicodeDate: true

        });
        
    });
</script>
@endsection
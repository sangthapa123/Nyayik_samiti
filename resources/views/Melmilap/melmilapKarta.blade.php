@extends('main')
@section('body')
<div class="container">
    <div class="row justify-content-center mt-2">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header"></div>
                </h3>

                <div class="card-body">
                    <form method="post" action='{{url("melmilap/$id/store")}}' enctype="multipart/form-data" id="melmilap form">
                        @csrf
                        <div class="border" style="border-radius: 4px; background-color:bisque;margin-bottom:10px;text-align:center;">
                            <span style="font-size: 16px; font-weight:bold;">मेलमिलाप कर्ता दर्ता</span>
                        </div>
                        <div class="border " style="border: 2px solid black;padding:10px; background: white">

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="full_name" style="margin-bottom: 10px;">पुरा नाम <span style="color: red;">*</span></label>
                                    </div>
                                    <input type="text" class="form-control" id="full_name" value="" name="full_name" style="margin-bottom: 20px;" placeholder="">
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="Province" style="margin-bottom: 10px;">फाेन नं</label>
                                    </div>
                                    <input type="text" class="form-control" id="phone" value="" name="phone" style="margin-bottom: 20px;" placeholder="">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="full_name" style="margin-bottom: 10px;">ठेगाना <span style="color: red;">*</span></label>
                                    </div>
                                    <!-- <input type="text" class="form-control" id="municipality" value="" name="municipality" style="margin-bottom: 20px;" placeholder=""> -->
                                    <select class="form-control custom-select" id="municipality" name="municipality" size="1" style="margin-bottom: 10px;width:100%;">
                                                <option selected value="">Select</option>
                                                @forelse($municipality as $muni)
                                                <option value="{{ $muni->id }}">{{$muni->name_np}}
                                                    ({{ $muni->district->name_np}}{{ $muni->state->name_np }})
                                                </option>
                                                @empty
                                                @endforelse
                                            </select>  
                                    
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="Province" style="margin-bottom: 10px;">वार्ड</label>
                                    </div>
                                    <!-- <input type="number" class="form-control" id="ward" value="" name="ward" style="margin-bottom: 20px;" placeholder=""> -->
                                    <select type="text" class="form-control  wardselect" id="ward" name="ward" value="" placeholder=" please enter your ward number">
                                            </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="full_name" style="margin-bottom: 10px;">इमेल <span style="color: red;">*</span></label>
                                    </div>
                                    <input type="text" class="form-control" id="email" value="" name="email" style="margin-bottom: 20px;" placeholder="">
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="Province" style="margin-bottom: 10px;">नागरिकता</label>
                                    </div>
                                    <input type="file" class="form-control" id="photo" value="" name="photo" style="margin-bottom: 20px;" placeholder="">
                                </div>
                                <!-- <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="Province" style="margin-bottom: 10px;">फाेटाे</label>
                                    </div>
                                    <input type="file" class="form-control" id="photo1" value="" name="photo1" style="margin-bottom: 20px;" placeholder="">
                                </div> -->
                            </div>

                            <div class="row">
                                <div class="col-sm-5">
                                    <button class="btn btn-success" type="submit">Submit Form</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@include('Melmilap.index')
@endsection
@section('script')
<script src="https://unpkg.com/nepali-date-picker@2.0.1/dist/jquery.nepaliDatePicker.min.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://unpkg.com/nepali-date-picker@2.0.1/dist/nepaliDatePicker.min.css" crossorigin="anonymous" />


<script>
    //Nepaify the text
    nepalify.interceptElementById("full_name");
</script>

@include('location.location_management')
@endsection

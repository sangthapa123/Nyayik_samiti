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
                        <form action='{{url("addmudda/$id/pakshya/pakshya_store")}}' method="post" enctype="multipart/form-data" id="pakshyaForm">
                            @csrf
                            <h3>पक्ष/निवेदनकाे विवरण</h3>
                            <hr>
                            <!-- <div class="form-group row" id="selectPakshya" onclick="clickpakshya(event)">
                            </div> -->

                            <div>
                                <span id="addto" class="addto">

                                </span>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-success btn-sm addbtn" onclick="add_row('#addto')">Add</button>
                                    <label for="pakshya_prakar"><b>थप्नुहाेस्</b></label>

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
@include('layouts.script')
@include('pakshya.index')

@endsection
@extends('main')
@section('body')
<div class="app-wrapper">
    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">
            <div class="row g-3 mb-4 align-items-center justify-content-between">
                <div class="col-auto">
                    <h1 class="app-page-title mb-0">Office Info</h1>
                </div>
            </div>
            <hr>
            <form action="{{ route('officeinfo.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-sm-3"><b>Name - नेपालीमा</b>
                        <input type="text" class="form-control nepalitype" id="name_np" name="name_nep" value="{{ $office->name_np ?? '' }}">
                    </div>
                    <div class="col-sm-3"><b>Name - English</b>
                        <input type="text" class="form-control" name="name_eng" value="{{ $office->name_en ?? '' }}">
                    </div>
                    <div class="col-sm-3"><b>Sub Name - नेपालीमा</b>
                        <input type="text" class="form-control nepalitype" id="subname_np" name="subname_nep" value="{{ $office->sub_name_np ?? '' }}">
                    </div>
                    <div class="col-sm-3"><b>Sub Name - English</b>
                        <input type="text" class="form-control" name="subname_eng" value="{{ $office->sub_name_en ?? '' }}">
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-sm-3"><b>Address - नेपालीमा </b>
                        <input type="text" name="address_nep" id="address_np" placeholder="" class="form-control nepalitype" value="{{ $office->address_np ?? '' }}"><br>
                    </div>
                    <div class="col-sm-3"><b>Address - English</b>
                        <input type="text" name="address_eng" placeholder="" class="form-control" value="{{ $office->address_en ?? '' }}">
                    </div>
                    <div class="col-sm-3"><b>Logo</b>
                        <input type="file" name="logo" id="value_nep" class="form-control">
                        <img src="{{ public_asset('') }}/{{ $office->local_logo ?? '' }}" style="width:200px" alt="">
                    </div>
                    
                </div>
                <div class="row">
                    <div class=" col-md-4">
                        <div class="pt-3">
                            <button type="submit" class="btn btn-success">Update Info</button>
                        </div>
                    </div>
                </div>

                <hr />


            </form>
        </div>
    </div>

    @endsection
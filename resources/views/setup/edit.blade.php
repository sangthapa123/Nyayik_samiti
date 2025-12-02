@extends('main')
@section('body')
<div class="app-wrapper">
    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">
            <div class="row g-3 mb-4 align-items-center justify-content-between">
                <div class="col-auto">
                    <h1 class="app-page-title mb-0">{{__('all.setup')}}</h1>
                </div>
            </div>
            <form action="{{route('setup.update',$setups ->id )}}" method="POST">
                @csrf {{method_field('put')}}
                <div class="row">
                    <div class="page-utilities">
                        <div class="row g-4 settings-section">
                            <div class="col-12 col-md-2">
                                <h3 class="section-title">{{__('all.general')}}</h3>
                            </div>
                            <div class="col-12 col-md-10">
                                <div class="app-card app-card-settings shadow-sm p-4">
                                    <div class="app-card-body">
                                        <div class="mb-3">
                                            <div class="container-fluid">
                                                <div class="row">
                                                    <div class="col-sm-6">{{__('all.type')}}
                                                        <select name="type" class="form-control">
                                                            <option value="">Select</option>
                                                            @foreach(App\Models\Setup::types as $type)
                                                            <option @if($setups->type == $type) selected @endif value="{{ $type }}"> {{ $type }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-sm-6">{{__('all.value')}}
                                                        <input type="text" name="value" placeholder="value" value="{{ $setups->value }}" class="form-control"><br>
                                                        <input type="hidden" name="value_nep" id="value_nep" value="{{ $setups->value_nep }}" class="form-control">
                                                    </div>
                                                
                                                </div>
                                                <br>
                                               
                                                <div class="row">

                                                    <div class="col-12 col-md-8">
                                                        <div class="pt-3">
                                                            <button class="btn btn-secondary">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

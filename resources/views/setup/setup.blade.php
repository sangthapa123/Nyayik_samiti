@extends('main')
@section('body')
<div class="app-wrapper">
    <div class="app-content pt-3 p-md-3 p-lg-4">
        <div class="container-xl">
            <div class="row g-3 mb-4 align-items-center justify-content-between">
                <div class="col-auto">
                    <h1 class="app-page-title mb-0"></h1>

                </div>
            </div>
            <hr>
            <form action="{{route('setup.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-sm-4"><b>{{__('all.type')}}</b>
                        <select name="type" class="form-control">
                            <option value="">Select</option>
                            @foreach(App\Models\Setup::types as $type)
                            <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-4"><b>{{__('all.value')}} -English </b>
                        <input type="text" name="value" placeholder="Enter in English" class="form-control"><br>
                    </div>
                    <div class="col-sm-4"><b>{{__('all.value')}} -नेपालीमा </b>
                        <input type="text" name="value_nep" id="value_nep" placeholder="नेपालिमा" class="form-control">
                    </div>
                </div>
        </div>
        <div class="row">
            <div class=" col-md-4">
                <div class="p-3">
                    <button type="submit" class="btn btn-success">Submit</button>
                </div>
            </div>
        </div>

        <hr />

        <div class="row  settings-section">
            <div class="col-12 col-md-10">
                <div class="app-card app-card-settings shadow-sm">
                    <label for="validationDefault01" class="form-label" id="label"></label>
                    <table class="table table-sm" style="width: 110%;">
                        <thead class="tablehead" >
                            <tr>
                                <th scope="col" style="width:10%">{{__('all.sn')}}</th>
                                <th scope="col" style="width:50%">{{__('all.type')}}</th>
                                <th scope="col">{{__('all.value')}}</th>
                                <th scope="col">{{__('all.action')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($setups as $setup)
                            <tr>
                                <td>{{$setup->id}}</td>
                                <td>{{$setup->type}}</td>
                                <td>{{$setup->value}}</td>
                                <td> <a href="{{ route('setup.edit',$setup->id)}}"><button type="button" class="btn btn-primary btn-sm">Edit</button></a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        </form>
    </div>
</div>

@endsection
@section('script')
<script>
    // console.log(nepalify);

    nepalify.interceptElementById("value_nep");

</script>
@endsection
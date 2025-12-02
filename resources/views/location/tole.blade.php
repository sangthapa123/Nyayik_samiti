@extends('main')
@section('body')
<style>
    .cursor-pointer {
        cursor: pointer;
    }
</style>
<div class="container-fluid">
    <div class="form-head page-titles d-flex  align-items-center">
        <div class="mr-auto  d-lg-block">
            <h2 class="text-black font-w600"> {{__('all.location')}}  </h2>
        </div>

    </div>
    <div class="default-tab border-bottom">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link " href="{{ url('/location') }}"><i class="la la-home mr-2"></i> {{__('all.municipality')}}  </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/location/district') }}"><i class="la la-user mr-2"></i>{{__('all.district')}}  </a>
            </li>
            <li class="nav-item">
                <a class="nav-link " href="{{ url('/location/state') }}"><i class="la la-user mr-2"></i>{{__('all.state')}} </a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="{{ url('/location/tole') }}"><i class="la la-user mr-2"></i>{{__('all.tole')}}  </a>
            </li>
        </ul>
    </div>
    <div class="tab-content ">
        <div class="tab-pane fade active show" id="home" role="tabpanel">
            <div class="card mt-4 ">
                <form action="{{  url('location/tole/store') }}" method="post">
                    @csrf
                    <div class="card-body row">
                        <div class="col-sm-4 ">
                            {{__('all.ss')}} 
                            <select type="text" name="state" class="form-control select2">
                                <option value="">Select</option>
                                @forelse($states as $state)
                                <option value="{{$state->id}}">{{$state->name}}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="col-sm-4">
                            {{__('all.sd')}} 
                            <select type="text" name="district" class="form-control select2" data-live-search="true" onchange="getMunicipality(this.value)">
                                <option value="">Select</option>
                                @forelse($districts as $district)
                                <option value="{{$district->id}}">{{$district->name}}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="col-sm-4">
                            {{__('all.sm')}} 
                            <select type="text" name="municipality" data-live-search="true" id="municipality" class="form-control">
                                <option value="">Select</option>
                                @forelse($municipalities as $municipality)
                                <option value="{{$municipality->id}}">{{$municipality->name}}</option>
                                @empty
                                @endforelse
                            </select>
                        </div>
                        <div class="col-sm-4">
                        {{__('all.at')}} 
                            <input type="text" name="name" class="form-control"><br>
                            <input type="text" name="name_np" id="name_np" placeholder="नेपालीमा"  class="form-control">
                        </div>
                        <div class="col-sm-4">
                            <br>
                            <button class="btn btn-success">Add </button>
                        </div>
                    </div>
                </form>
                <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                            <th>{{__('all.sn')}} </th>
                            <th>{{__('all.location')}} </th>
                            <th>{{__('all.dis')}} </th>
                            <th>{{__('all.muni')}} </th>
                            <th>{{__('all.to')}} </th>
                            <th>{{__('all.tnep')}} </th>

                            <th>{{__('all.action')}} </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $key => $val)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $val->state->name }}</td>
                            <td>{{ $val->district->name }}</td>
                            <td>{{ $val->municipality->name }}</td>
                            <td>{{ $val->name }}</td>
                            <td>{{ $val->name_np }}</td>
                            <td><a href="{{url('location/toleedit',$val->id)}}" class="btn btn-sm btn-primary">Edit</a></td>
                        </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    nepalify.interceptElementById('name_np');
</script>
@endsection
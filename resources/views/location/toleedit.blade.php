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
            <h2 class="text-black font-w600"> {{__('all.location')}} </h2>
        </div>

    </div>
    <div class="default-tab border-bottom">
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link " href="{{ url('/location') }}"><i class="la la-home mr-2"></i> {{__('all.municipality')}}  </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/location/district') }}"><i class="la la-user mr-2"></i> {{__('all.district')}}  </a>
            </li>
            <li class="nav-item">
                <a class="nav-link " href="{{ url('/location/state') }}"><i class="la la-user mr-2"></i> {{__('all.state')}}  </a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="{{ url('/location/tole') }}"><i class="la la-user mr-2"></i> {{__('all.tole')}}  </a>
            </li>
        </ul>
    </div>
    <div class="tab-content ">
        <div class="tab-pane fade active show" id="home" role="tabpanel">
            <div class="card mt-4 ">
                <form action="{{url('location/toleupdate',$toles->id)}}" method="post">
                    @csrf 
                    <div class="card-body row">
                        
                        
                        <div class="col-sm-4">
                            {{__('all.us')}} 
                            <input type="text" name="name" class="form-control"  value="{{$toles->name}}">
                            <input type="text" name="name_np" id="name_np" class="form-control" placeholder="नेपालीमा"  value="{{$toles->name_np}}">
                        </div>
                        <div class="col-sm-4">
                            <br>
                            <button type="submit" class="btn btn-success">update</button>
                        </div>
                    </div>
                </form>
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
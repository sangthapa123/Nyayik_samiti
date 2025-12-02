@extends('main')
@section('body')
<div class="container p-4">
    <div class="card p-3">

        <div class="col-md-4">
            <h4>मुद्दा नम्बर २०७८/०७९ - लैगिंक हिंसा</h4>
            <button class="btn btn-info btn-sm" name="btn">प्रकृयामा</button><br>
            <button class="btn btn-success btn-sm" name="btn" style="margin-top: 5px;">स्विकृत निवेदन</button>
        </div>
        <div class="row">
            <div class="col-md-4">
            <button class="btn btn-primary btn-sm" name="btn" style="margin-top: 5px;">पक्ष</button><br>
            <i class="align-middle" data-feather="user"></i> <span class="align-middle">Ram prasad thakur</span><br>
            <i class="align-middle" data-feather="user"></i> <span class="align-middle">kghdkajgkgk gdkjakgh</span>

            </div>
            <div class="col-md-4">
            <button class="btn btn-primary btn-sm" name="btn" style="margin-top: 5px;">विपक्ष</button><br>
            <i class="align-middle" data-feather="user"></i> <span class="align-middle">Hari prasad Sharma</span><br>
            <i class="align-middle" data-feather="user"></i> <span class="align-middle">ashgdakk ggajh</span>

            </div>
        </div><br><br>
        <div>
        @foreach($list as $detail)
            <span style="margin-bottom: 4px;"> <a href="#" class="btn btn-sm btn-info" title="Edit">इडिट <i class="fas fa-edit"></i></a></span>
            <span style="margin-bottom: 4px;"><a href='{{route("addMudda.show",$detail->id)}}' class="btn btn-sm btn-primary " title="view">विवरण हेर्नुहाेस्<i class="fa fa-eye" aria-hidden="true"></i></a></span>
            <span style="margin-bottom: 4px;"><a href='#' class="btn btn-sm btn-danger " title="setting">सेटिङ्ग <i class="fa fa-cog"></i></a></span>
            <span>
                <form action="#" method="post">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" type="submit" name="btn" value="Delete" onclick=" return confirm('Are you sure you want to delete this item?');" title="Delete"><i class="fas fa-trash"></i></button>
                </form>
            </span>
            @endforeach

        </div>
    </div>
</div>
@endsection
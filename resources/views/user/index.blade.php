@extends('main')
@section('style')
<style>
    .switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        -webkit-transition: .4s;
        transition: .4s;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        -webkit-transition: .4s;
        transition: .4s;
    }

    input:checked+.slider {
        background-color: #2196F3;
    }

    input:focus+.slider {
        box-shadow: 0 0 1px #2196F3;
    }

    input:checked+.slider:before {
        -webkit-transform: translateX(26px);
        -ms-transform: translateX(26px);
        transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
        border-radius: 34px;
    }

    .slider.round:before {
        border-radius: 50%;
    }
</style>
@endsection
@section('body')
<div class="container">
    <div class="row justify-content-center mt-2">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">{{ __('all.register') }}</div>
                </h3>

                <div class="card-body">
                    <form method="POST" action="{{url('/users/store')}}" onsubmit=" return confirm('Are you sure you want to save this item?');" class="ajax">
                        @csrf

                        <div class="row mb-3">
                            <label for="name" class="col-md-3 col-form-label text-md-end">{{ __('all.username') }}</label>

                            <div class="col-md-3">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <label for="email" class="col-md-3 col-form-label text-md-end">{{ __('all.email') }}</label>

                            <div class="col-md-3">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">

                            <label for="password" class="col-md-3 col-form-label text-md-end">{{ __('all.newpassword') }}</label>

                            <div class="col-md-3">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <label for="password-confirm" class="col-md-3 col-form-label text-md-end">{{ __('all.confpass') }}</label>

                            <div class="col-md-3">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="role" class="col-md-3 col-form-label text-md-end">{{ __('all.role') }}</label>

                            <div class="col-md-3">
                                <select id="role" type="role" class="form-control @error('role') is-invalid @enderror" name="role" value="{{ old('role') }}" required autocomplete="role">
                                    <option value="">Select</option>
                                    <option value="admin">Admin</option>
                                    <option value="user">User</option>
                                </select>

                                @error('role')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="row justify-content-center" style="margin-top: 4px;">
    <div class="col-md-12">
        <table class="table table-bordered table-hover" style="border: 1px solid black; width:80%; text-align:center; margin-left:auto; margin-right:auto;">
            <tablehead>
                <tr style="background-color:lightgray;">
                    <th style=" color:black;">{{__('all.sn')}}</th>
                    <th style=" color:black;">{{__('all.username')}}</th>
                    <th scope="col" style=" color:black;">{{__('all.email')}}</th>
                    <th style="text-align:center; color:black;">{{__('all.active')}}</th>

                    <th colspan="3" style=" text-align: center; color:black;">{{__('all.action')}}</th>
                </tr>
            </tablehead>
            @foreach($set as $sets)
            <tr>
                <td>{{$sets->id}}</td>
                <td>{{ $sets->name }}</td>
                <td>{{ $sets->email }}</td>
                <td>{{ $sets->active == '1' ? 'active' : 'de-active' }}</td>

                <td>
                    <a href="{{url('/users/useredit',$sets->id)}}" class="btn btn-info btn-md"><i class="fas fa-edit"></i></button></a>
                </td>

                <td>
                    <a href="{{url('/users/passwordreset',$sets->id)}}" class="btn btn-primary btn-md" onclick=" return confirm('Are you sure you want to change the password?');"><i class="fas fa-key"></i></a>
                </td>

                <td>

                    @if( $sets->active == '1')
                    <a class="btn btn-sm btn-danger" href="{{ url('users/statusupdate',$sets->id) }}"> de-active </a>
                    @else
                    <a class="btn btn-sm btn-success" href="{{ url('users/statusupdate',$sets->id) }}"> active </a>
                    @endif
                </td>

                <!-- <form action="{{url('/users/delete',$sets->id)}}" method="post">
                    @csrf
                    @method('DELETE')
                    <td>
                        <button class="btn btn-danger btn-md" type="submit" name="btn" value="Delete"><i class="fas fa-trash"></i></button>
                    </td>
                </form> -->
            </tr>
            @endforeach
        </table>
    </div>

</div>
@endsection
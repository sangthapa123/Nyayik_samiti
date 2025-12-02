@extends('layouts.app')

@section('content')
<style>
    .col-form-label {
        text-align: right;
        font-weight: 700;
    }

    * {
        user-select: none;
    }

    .public {
        border: none;
        background-color: #d42c2c;
        border-radius: 4px;
        height: 40%;
        margin-top: 20%;

    }

    p {
        font-size: 18px;
        color: white;
        margin-top: 10%;
        padding: 5px;
        margin-left: 5px;
    }
</style>
<div class="container">
    <div class="row ">
        <div class="col-md-12">
            <div class="card" style="width: 50%; margin-left:300px;">
                <div class="card-header text-center font-weight-bolder text-white" style="background: #d42c2c;color:white !important;"><b>मुद्दा दर्ता</b></div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">इमेल </label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end"> पासवर्ड </label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        {{-- <div class="row mb-3">--}}
                        {{-- <div class="col-md-6 offset-md-4">--}}
                        {{-- <div class="form-check">--}}
                        {{-- <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>--}}

                        {{-- <label class="form-check-label" for="remember">--}}
                        {{-- {{ __('Remember Me') }}--}}
                        {{-- </label>--}}
                        {{-- </div>--}}
                        {{-- </div>--}}
                        {{-- </div>--}}

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    लगइन गर्नुहोस
                                </button>

                                {{-- @if (Route::has('password.request'))--}}
                                {{-- <a class="btn btn-link" href="{{ route('password.request') }}">--}}
                                {{-- {{ __('Forgot Your Password?') }}--}}
                                {{-- </a>--}}
                                {{-- @endif--}}
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title></title>

    <!-- Scripts -->
    <script src="{{ public_asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ public_asset('css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.min.css" integrity="sha512-q3eWabyZPc1XTCmF+8/LuE1ozpg5xxn7iO89yfSOd5/oKvyqLngoNGsx8jq92Y8eXJ/IRxQbEC+FGSYxtk2oiw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body style="background: #ecf0f5">
    <div id="app" style="background: #ecf0f5">
        <nav class="navbar navbar-expand-md navbar-light text-white shadow-sm" style="background-color: #006eaf !important;">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <img src="https://dotm.gov.np/Files/Images/gov-logo.png" style="width:70px" class="image" alt="">

                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>
                

                <div class="header-title-section" style="text-align:center;">
                    <span style="font-size: 25px; font-weight: 400; color:white;">
                        <span class="header-title" >{{ officeInfo()->name_np ?? '' }}</span><br>
                        <span class="header-sub-title">{{ officeInfo()->sub_name_np ?? '' }}</span><br>
                        <span class="header-address" style="color: red; color:white; font-size:large;"> {{ officeInfo()->address_np ?? '' }}</span>
                    </span>
                </div>

                <div class=" " style="float: right">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto ">
                        <li style="float: right">
                            <div style="width: 70px">
                                @if(officeInfo())
                                <img class="image" style="width: 100%" src="{{ public_asset('') }}/{{ officeInfo()->local_logo ?? '' }}" alt="">
                                @endif
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
  @yield('script')
</body>

</html>
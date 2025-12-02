<div class="main">

	<nav class="navbar navbar-expand navbar-light navbar-bg" id="navbar">
		<a class="sidebar-toggle js-sidebar-toggle">
			<i class="hamburger align-self-center"></i>
		</a>
		<div class="header">
			<div class=" headerclass">
				<div class="  ">
					<a href="https://tilottamamun.gov.np/sites/all/themes/newmun/new_logo.png">
						<img class="  header-logo" src="https://dotm.gov.np/Files/Images/gov-logo.png" alt="Tilottama Municipality">
					</a>
				</div>
				<div class="header-title-section">
					<span class="header-title">{{ officeInfo()->name_np ?? '' }}</span><br>
					<span class="header-sub-title">{{ officeInfo()->sub_name_np ?? '' }}</span><br>
					<span class="header-address" style="color: red; color:white; font-size:small;">{{ officeInfo()->address_np ?? '' }}</span>
				</div>

			</div>
		</div>


		<div class="dropdown">
			<div class="navbar-collapse collapse dropdown">
				<ul class="navbar-nav navbar-align">
					<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="color:lightpink;">
							<span><img src="{{ public_asset('./image/1666248943.png') }}" width="30px" alt="" style="margin-left:650px;margin-top:0px;"></span>
							{{ Auth::user()->name }} </a>

						<span class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink" style="text-align: left; color:burlywood;">
							<a class="dropdown-item" style=" color:black; " href="{{url('language/en')}}">English Lang</a>
							<a class="dropdown-item" style=" color:black; " href="{{url('language/np')}}">नेपाली भाषा </a>
							<!-- <a class="dropdown-item" style=" color:black; " href="{{url('passwordreset')}}">Change Password</a> -->
							<a class="dropdown-item" style=" color:black; " href="{{ route('logout') }}" onclick="event.preventDefault();
                                                  document.getElementById('logout-form').submit();">

								<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
									@csrf
								</form>
								{{ __('Logout') }}
							</a>
						</span>
					</li>
				</ul>
			</div>
			<div>
				<div class="ml-auto nepali-clocks" style="font-size: 15px; color: white ; margin-top:-60px; font-weight:bold;">
					<span class="n-date"> </span>
					<span class="n-time"> </span>
				</div>
			</div>
		</div>

	</nav>
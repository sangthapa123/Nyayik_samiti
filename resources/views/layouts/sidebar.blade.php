<div class="wrapper">
	<nav id="sidebar" class="sidebar js-sidebar">
		<div class="sidebar-content js-simplebar">
			<a class="sidebar-brand" href="#">
				<span class="align-middle">न्यायिक समिति</span>
			</a>

			<ul class="list-unstyled components">
			<li class="sidebar-item {{ Request::is('home')?'active':'';}}">
                    <a class="sidebar-link" href="{{url('dashboard')}}">
					<i class="align-middle" data-feather="sliders"></i> <span class="align-middle"><b>{{__('all.dashboard')}}</b></span>
					</a>
                </li>
                <li class="sidebar-item {{ Request::is('mudda')?'active':'';}} && {{ Request::is('mudda/store')?'active':'';}}">
                    <a href="#homeSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle sidebar-link">
					<i class="align-middle" data-feather="aperture"></i> <span class="align-middle"><b>{{__('all.mudda')}}</b></span>
					</a>
                    <ul class="collapse list-unstyled" id="homeSubmenu">
                        <li>
                            <a href="{{url('muddalist')}}">{{__('all.muddaharu')}}</a>
                        </li>
                        <li>
                            <a href="{{route('mudda_create.index')}}">{{__('all.thapnuhos')}}</a>
                        </li>
                       
                    </ul>
                </li>
				<li class="sidebar-item">
                    <a class="sidebar-link" href="{{url('addMudda')}}">
					<i class="align-middle" data-feather="sliders"></i> <span class="align-middle"><b>{{__('all.add')}}</b></span>
					</a>
                </li>
                <li class="sidebar-item">
                    <a href="#report" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle sidebar-link">
					<i class="align-middle" data-feather="aperture"></i> <span class="align-middle"><b>{{__('all.report')}}</b></span>
					</a>
                    <ul class="collapse list-unstyled" id="report">
                        <li>
                            <a href="#">{{__('all.nibedan report')}}</a>
                        </li>
                        <li>
                            <a href="#">{{__('all.counting')}}</a>
                        </li>
                       
                    </ul>
                </li>
                <li class="sidebar-item">
                    <a href="#setting" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle sidebar-link">
					<i class="align-middle" data-feather="aperture"></i> <span class="align-middle"><b>{{__('all.setting')}}</b></span>
					</a>
                    <ul class="collapse list-unstyled" id="setting">
                        <li>
                            <a href="{{url('create_user')}}">{{__('all.userharu')}}</a>
                        </li>
                        <li>
                            <a href="{{url('setup')}}">{{__('all.aarthikbarsha')}}</a>
                        </li>
                        <li>
                            <a href="{{url('melmilapKarta')}}">{{__('all.melmilap')}}</a>
                        </li>
                        <li>
                            <a href="#">{{__('all.customFile')}}</a>
                        </li>
                        <li>
                            <a href="{{url('setup')}}">{{__('all.ward')}}</a>
                        </li>
                        <li>
                            <a href="{{url('setup')}}">{{__('all.roles')}}</a>
                        </li>
                        <li>
                            <a href="{{url('setup')}}">{{__('all.muddaKisim')}}</a>
                        </li>
                        <li>
                            <a href="{{url('setup')}}">{{__('all.muddaBisaye')}}</a>
                        </li>
                        <li>
                            <a href="{{url('officeinfo')}}">{{__('all.karyalay')}}</a>
                        </li>
                       
                    </ul>
                </li>
				<!-- <li class= "sidebar-item {{ Request::is('apanga')?'active':'';}} && {{ Request::is('apanga/create')?'active':'';}}">
					<a class="sidebar-link" href="{{url('apanga')}}">
						<i class="align-middle" data-feather="sliders"></i> <span class="align-middle"><b>{{__('all.apanga')}}</b></span>
					</a>
				</li> -->
                
                
            </ul>
		</div>
	</nav>
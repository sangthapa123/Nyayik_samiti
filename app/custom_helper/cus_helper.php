<?php
use App\Models\LocationState;
use App\Models\LocationDistrict;
use App\Models\LocationTole;
use App\Models\LocationMunicipality;


function public_asset($path, $secure = null)
{
    return asset('/public/' . trim($path, '/'), $secure);
}

function currentFiscalYear(){
    return '2078/79';
}
function officeInfo(){
    return \Cache::remember('officeInfo', 60, function () {
        return \App\Models\OfficeInfo::first();
    });

//    \Cache::forget('officeInfo');
}

if (!function_exists('district')) {
    function district()
    {
        $district = LocationDistrict::district();
        return $district->district;
    }
    if (!function_exists('municipality')) {
        function municipality()
        {
            $municipality = LocationMunicipality::municipality();
            return $municipality->municipality;
        }
    }
    if (!function_exists('state')) {
        function state()
        {
            $state = LocationState::state();
            return $state->state;
        }
    }
    if (!function_exists('tole')) {
        function tole()
        {
            $tole = LocationTole::tole();
            return $tole->tole;
        }
    }
}


?>
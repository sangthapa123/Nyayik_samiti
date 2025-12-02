<?php

use App\Http\Controllers\AddMuddaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MuddaController;
use App\Http\Controllers\OfficeInfoController;
use App\Http\Controllers\SetupController;
use App\Http\Controllers\MelmilapController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SambandhitController;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('/auth/login');
});

Auth::routes();

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [\App\Http\Controllers\HomeController::class, 'index']);

    //Mudda 
    Route::resource('mudda_create', MuddaController::class);

    //Mudda_setup 
    Route::resource('setup', SetupController::class);

    //Officesetup
    Route::resource('officeinfo', OfficeInfoController::class);

    //usercreate
    Route::resource('create_user', UserController::class);

    //Adding New Mudda

    Route::resource('addMudda', AddMuddaController::class);
    Route::get('muddalist', [\App\Http\Controllers\AddMuddaController::class, 'muddaList']);

    Route::prefix('/addmudda/{details_id}')->group(function () {
        Route::get('/pakshya/create', [\App\Http\Controllers\AddMuddaController::class, 'pakshyacreate']);
        Route::post('pakshya/pakshya_store', [\App\Http\Controllers\AddMuddaController::class, 'PakshyaStore']);
        Route::get('pakshya/pakshya_edit/{id}', [\App\Http\Controllers\AddMuddaController::class, 'PakshyaEdit']);
        Route::post('pakshya_update/{id}', [\App\Http\Controllers\AddMuddaController::class, 'PakshyaUpdate']);
        Route::delete('pakshya/destroy{id}', [\App\Http\Controllers\AddMuddaController::class, 'pakashyaDestroy']);
    });
    //url for the pakshya List
    Route::get('pakshya/list', [\App\Http\Controllers\AddMuddaController::class, 'PakshyaList']);


    Route::post('/addmudda/{details_id}/bipakshya/store', [\App\Http\Controllers\BipakshyaController::class, 'store']);
    Route::prefix('/addmudda/{details_id}')->group(function () {
        Route::get('/bipakshya/create', [\App\Http\Controllers\BipakshyaController::class, 'create']);
        Route::get('bipakshya/edit/{id}', [\App\Http\Controllers\BipakshyaController::class, 'edit']);
        Route::post('bipakshya/update/{id}', [\App\Http\Controllers\BipakshyaController::class, 'update']);
        Route::delete('bipakshya/destroy/{id}', [\App\Http\Controllers\BipakshyaController::class, 'destroy']);
    });
    
    //url for sambandhit list
    Route::post('/addmudda/{details_id}/sambandhit/store', [\App\Http\Controllers\SambandhitController::class, 'store']);
    Route::prefix('/sambandhit/{details_id}')->group(function () {
        Route::get('/sambandhit/create', [\App\Http\Controllers\SambandhitController::class, 'create']);
        Route::get('sambandhit/edit/{id}', [\App\Http\Controllers\SambandhitController::class, 'edit']);
        Route::post('sambandhit/update/{id}', [\App\Http\Controllers\SambandhitController::class, 'update']);
        Route::delete('sambandhit/destroy/{id}', [\App\Http\Controllers\SambandhitController::class, 'destroy']);
    });

    //url for sambandhit list
    Route::prefix('/dates/{details_id}')->group(function () {
        Route::get('/files/create', [\App\Http\Controllers\FormAndFormController::class, 'create']);
        Route::post('files/store', [\App\Http\Controllers\FormAndFormController::class, 'store']);
        Route::get('files/edit/{id}', [\App\Http\Controllers\FormAndFormController::class, 'edit']);
        Route::post('files/update/{id}', [\App\Http\Controllers\FormAndFormController::class, 'update']);
        Route::delete('files/destroy/{id}', [\App\Http\Controllers\FormAndFormController::class, 'destroy']);
    });

    //MelmilapKarta/Lawyer
    Route::prefix('/melmilap/{details_id}')->group(function () {
        Route::get('/create',[\App\Http\Controllers\MelmilapController::class, 'create']);
        Route::post('/store',[\App\Http\Controllers\MelmilapController::class, 'store']);
        Route::get('/edit/{id}',[\App\Http\Controllers\MelmilapController::class, 'edit']);
        Route::post('/update/{id}',[\App\Http\Controllers\MelmilapController::class, 'update']);
        Route::delete('/delete/{id}',[\App\Http\Controllers\MelmilapController::class, 'destroy']);
    });

//Routes for language

    Route::get('/language/{locale}', [App\Http\Controllers\LanguageController::class, 'switchLang']);

//routes for location
    Route::get('location/state', [LocationController::class, 'state']);
    Route::get('location/district', [LocationController::class, 'district']);
    Route::get('location/municipality', [LocationController::class, 'index']);
    Route::get('location/tole', [LocationController::class, 'tole']);
    Route::get('location/cache', [LocationController::class, 'index']);

    Route::get('/getLocationDistrict', [\App\Http\Controllers\LocationController::class, 'getLocationDistrict']);
    Route::get('/getLocationAllDistrict', [\App\Http\Controllers\LocationController::class, 'getLocationAllDistrict']);
    Route::get('/getLocationMunicipality', [\App\Http\Controllers\LocationController::class, 'getLocationMunicipality']);
    Route::get('/getLocationTole', [\App\Http\Controllers\LocationController::class, 'getLocationTole']);

    Route::get('/location', [App\Http\Controllers\LocationController::class, 'index']);
    Route::get('/location/state', [App\Http\Controllers\LocationController::class, 'state']);
    Route::post('/location/state/store', [App\Http\Controllers\LocationController::class, 'stateStore']);
    Route::get('/location/district', [App\Http\Controllers\LocationController::class, 'district']);
    Route::post('/location/district/store', [App\Http\Controllers\LocationController::class, 'districtStore']);
    Route::post('/location/municipality/store', [App\Http\Controllers\LocationController::class, 'municipalityStore']);
    Route::get('/location/tole', [App\Http\Controllers\LocationController::class, 'tole']);
    Route::post('/location/tole/store', [App\Http\Controllers\LocationController::class, 'toleStore']);
    Route::get('/location/stateedit/{id}', [App\Http\Controllers\LocationController::class, 'stateedit']);
    Route::get('/location/districtedit/{id}', [App\Http\Controllers\LocationController::class, 'districtedit']);
    Route::get('/location/municipalityedit/{id}', [App\Http\Controllers\LocationController::class, 'municipalityedit']);
    Route::get('/location/toleedit/{id}', [App\Http\Controllers\LocationController::class, 'toleedit']);
    //update routes
    Route::post('/location/stateupdate/{id}', [App\Http\Controllers\LocationController::class, 'stateupdate']);
    Route::post('/location/districtupdate/{id}', [App\Http\Controllers\LocationController::class, 'districtupdate']);
    Route::post('/location/municipalityupdate/{id}', [App\Http\Controllers\LocationController::class, 'municipalityupdate']);
    Route::post('/location/toleupdate/{id}', [App\Http\Controllers\LocationController::class, 'toleupdate']);

    
});

<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DCA;
// use App\Http\Controllers\Hotr;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    // return view('welcome');
    return view('dcabasic.dca');

});
Route::get('/student', function(){
        return view('dcabasic.dcastudent');

});
Route::post('savedcastudent', [DCA::class, 'savedcastudent']);
Route::post('dcalogin', [DCA::class, 'dcalogin']);
Route::get('getdcastudent', [DCA::class, 'getdcastudent']);
Route::get('getdcanumber', [DCA::class, 'getdcanumber']);
Route::delete('deletedcastudent/{id}', [DCA::class, 'deletedcastudent']);



// dcalogin
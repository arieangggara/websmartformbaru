<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\pageoeeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\dashboardadminpoController;
use App\Http\Controllers\listadminpoController;
/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

// Form login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Proses login
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth.session'])->group(function () {

    // Dashboard


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dashboardadminpo', [dashboardadminpoController::class, 'index'])->name('dashboardadminpo');

    Route::get('/listadminpo', [ListadminpoController::class, 'index'])->name('listadminpo');

    Route::get('/applyFilter', [ListadminpoController::class, 'applyFilter'])->name('applyFilter');

    // Halaman OEE
    Route::get('/oee', [pageoeeController::class, 'index'])->name('oee.index');

    // 🔥 DATA OEE (SUDAH MASUK)
    Route::get('/get-oee', [pageoeeController::class, 'getOee'])->name('oee.get');

    // 🔥 SEARCH OEE (SUDAH MASUK)
    Route::get('/search-oee', [pageoeeController::class, 'searchoee'])->name('oee.search');

    Route::get('/get-grid-data', [pageoeeController::class, 'getGridData'])
    ->name('grid.data');

    Route::get('/dashboardadminpo/konfirmasi', [DashboardadminpoController::class, 'konfirmasi'])
    ->name('dashboardadminpo.konfirmasi');

    Route::get('/dashboardadminpo/changepo', [DashboardadminpoController::class, 'changepo'])
    ->name('dashboardadminpo.changepo');
});


/*
|--------------------------------------------------------------------------
| PUBLIC (TANPA LOGIN)
|--------------------------------------------------------------------------
*/

// dropdown / filter line
Route::get('/get-line', [pageoeeController::class, 'getLine'])->name('line.get');


/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    return redirect()->route('login');
});

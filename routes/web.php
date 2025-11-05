<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DjurnalController;
use App\Http\Controllers\HjurnalController;
use App\Http\Controllers\KelompokController;
use App\Http\Controllers\PerkiraanController;
use App\Http\Controllers\TabelAkuntansiHistoryBackupController;
use App\Http\Controllers\TabelAkuntansiJurnalKeluarController;
use App\Http\Controllers\TabelAkuntansiJurnalMasukController;
use App\Http\Controllers\TabelAkuntansiMasterController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('Djurnal', DjurnalController::class);
Route::resource('Hjurnal', HjurnalController::class);
Route::resource('Kelompok', KelompokController::class);
Route::resource('Perkiraan', PerkiraanController::class);
Route::resource('TabelAkuntansiHistoryBackup', TabelAkuntansiHistoryBackupController::class);
Route::resource('TabelAkuntansiJurnalKeluar', TabelAkuntansiJurnalKeluarController::class);
Route::resource('TabelAkuntansiJurnalMasuk', TabelAkuntansiJurnalMasukController::class);
Route::resource('TabelAkuntansiMaster', TabelAkuntansiMasterController::class);
Route::resource('dashboard', DashboardController::class);
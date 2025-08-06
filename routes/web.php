<?php

use App\Http\Controllers\AnalisisDataController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryEntriController;
use App\Http\Controllers\KLKHBatuBaraController;
use App\Http\Controllers\KLKHDisposalController;
use App\Http\Controllers\KLKHHaulRoadController;
use App\Http\Controllers\KLKHLoadingPoint;
use App\Http\Controllers\KLKHLoadingPointController;
use App\Http\Controllers\KLKHLumpurController;
use App\Http\Controllers\KLKHOGSController;
use App\Http\Controllers\KLKHSimpangEmpatController;
use App\Http\Controllers\PayloadExcavatorController;
use App\Http\Controllers\ReferenceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard.index');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login/post', [AuthController::class, 'login_post'])->name('login.post');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::group(['middleware' => ['auth']], function(){

    Route::get('/dashboards', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::get('/reference', [ReferenceController::class, 'index'])->name('reference.index');
    Route::post('/reference/update', [ReferenceController::class, 'update'])->name('reference.update');

    Route::get('/analisisData', [AnalisisDataController::class, 'index'])->name('analisisData.index');
    Route::get('/analisisData/testing', [AnalisisDataController::class, 'testing'])->name('analisisData.testing');
    Route::match(['get', 'post'], '/analisisData/analisis', [AnalisisDataController::class, 'analisis'])->name('analisisData.analisis');
    Route::get('/analisisData/result', [AnalisisDataController::class, 'result'])->name('analisisData.result');

    Route::get('/historyEntri', [HistoryEntriController::class, 'index'])->name('historyEntri.index');
    Route::get('/historyEntri/show/{uuid}', [HistoryEntriController::class, 'show'])->name('historyEntri.show');
    Route::get('/historyEntri/delete/{uuid}', [HistoryEntriController::class, 'delete'])->name('historyEntri.delete');
});

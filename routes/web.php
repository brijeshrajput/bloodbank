<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BloodSampleController;
use App\Http\Controllers\HospitalController;
use Illuminate\Support\Facades\Route;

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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [BloodSampleController::class, 'index'])->name('home');

Route::get('/blood-samples', [BloodSampleController::class, 'bloodSamples'])->name('blood_samples');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::middleware('user_can:hospital')->group(function () {
        Route::get('/hospital/add-blood-sample', [HospitalController::class, 'addBloodSample'])->name('hospital.add_blood_sample');
        Route::post('/hospital/add-blood-sample', [HospitalController::class, 'storeBloodSample'])->name('hospital.store_blood_sample');
        Route::delete('/hospital/delete-blood-sample/{id}', [HospitalController::class, 'deleteBloodSample'])->name('hospital.delete_blood_sample');
        Route::get('/hospital/blood-samples', [BloodSampleController::class, 'bloodSamples'])->name('hospital.blood_samples');
        Route::get('/hospital/view-requests', [HospitalController::class, 'viewRequests'])->name('hospital.view_requests');
        Route::post('/hospital/handle-request/{requestId}', [HospitalController::class, 'handleRequest'])->name('hospital.handle_request');
    });

    Route::middleware('user_can:receiver')->group(function () {
        Route::get('/blood-sample/sent-requests', [BloodSampleController::class, 'sentRequests'])->name('blood_sample.sent_requests');
        Route::post('/blood-sample/request/{id}', [BloodSampleController::class, 'requestSample'])->name('blood_sample.request');
        Route::delete('/blood-sample/cancel-request/{id}', [BloodSampleController::class, 'cancelRequest'])->name('blood_sample.cancel_request');
    });

});
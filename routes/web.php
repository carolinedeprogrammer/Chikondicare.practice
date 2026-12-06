<?php
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('patients', PatientController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update']);
Route::get('check-ins', [PatientController::class, 'checkedIn'])->name('patients.checked-in');
Route::post('patients/{patient}/check-in', [PatientController::class, 'checkIn'])->name('patients.check-in');
Route::post('patients/{patient}/attended', [PatientController::class, 'markAttended'])->name('patients.attended');
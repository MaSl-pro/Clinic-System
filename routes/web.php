<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DoctorController; 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController; 
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\Auth\AuthenticatedSessionController; 
use App\Http\Controllers\Auth\RegisteredUserController; 
use App\Http\Controllers\PatientController; 


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/logout', [AuthenticatedSessionController::class, 'logout'])->name('logout');
});
 
    Route::get('/login', [AuthenticatedSessionController::class, 'showLoginForm'])->name('login'); 
    Route::post('/login', [AuthenticatedSessionController::class, 'login'])->name('login.submit');
    Route::get('/register', [RegisteredUserController::class, 'showRegisterForm'])->name('register'); 
    Route::post('/register', [RegisteredUserController::class, 'register'])->name('register.submit');
    
Route::middleware(['auth', 'role:patient'])->prefix('patient')->group(function () 
{ 
 
    Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('patient.dashboard'); 
 
    Route::post('/appointments', [PatientController::class, 'storeAppointment'])->name('patient.appointments.store'); 
 
    Route::put('/appointments/{id}', [PatientController::class,'updateAppointment'])->name('patient.appointments.update'); 
 
    Route::delete('/appointments/{id}', [PatientController::class, 
    'cancelAppointment'])->name('patient.appointments.cancel'); 
}); 

Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->group(function () { 
     
    //Show dashboard 
    Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('doctor.dashboard'); 
 
    //Approve appointment 
    Route::post('/appointments/{id}/approve', [DoctorController::class, 
'approveAppointment'])->name('doctor.appointments.approve'); 
 
    //Decline appointment 
    Route::post('/appointments/{id}/decline', [DoctorController::class, 
'declineAppointment'])->name('doctor.appointments.decline'); 
 
});
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () { 
 
    //Admin Dashboard (loads all data for display) 
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard'); 
 
    //Manage Doctors (in dashboard + modals) 
    Route::post('/doctors', [AdminController::class, 'storeDoctor'])->name('admin.doctors.store'); 
    Route::put('/doctors/{id}', [AdminController::class, 'updateDoctor'])->name('admin.doctors.update'); 
    Route::delete('/doctors/{id}', [AdminController::class, 'deleteDoctor'])->name('admin.doctors.delete'); 
 
    //Manage Patients (in dashboard + modals) 
    Route::post('/patients', [AdminController::class, 'storePatient'])->name('admin.patients.store'); 
    Route::put('/patients/{id}', [AdminController::class, 'updatePatient'])->name('admin.patients.update'); 
    Route::delete('/patients/{id}', [AdminController::class, 'deletePatient'])->name('admin.patients.delete'); 
});


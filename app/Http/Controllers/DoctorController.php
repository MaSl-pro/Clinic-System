<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Patient; 
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
class DoctorController extends Controller 
{ 
    /** 
     * Show the doctor dashboard with their appointments. 
     */ 
    public function dashboard() 
    { 
        $user = Auth::user(); 
        $doctor = $user->doctor; 
 
        // Load only this doctor's appointments 
        $appointments = Appointment::with(['patient.user']) 
            ->where('doctor_id', $doctor->id) 
            ->orderBy('appointment_time', 'asc') 
            ->get(); 
 
        return view('doctor.dashboard', [ 
            'user'         => $user, 
            'doctor'       => $doctor, 
            'appointments' => $appointments, 
        ]); 
    } 
 
    /** 
     * Approve an appointment (doctor only). 
     */ 
    public function approveAppointment($id) 
    { 
        $user = Auth::user(); 
        $doctor = $user->doctor; 
 
        $appointment = Appointment::where('id', $id) 
            ->where('doctor_id', $doctor->id) 
            ->firstOrFail(); 
 
        $appointment->update(['status' => 'approved']); 
 
        return redirect() 
            ->route('doctor.dashboard') 
 
            ->with('success', 'Appointment approved successfully.'); 
    } 
 
    /** 
     * Decline an appointment (doctor only). 
     */ 
    public function declineAppointment($id) 
    { 
        $user = Auth::user(); 
        $doctor = $user->doctor; 
 
        $appointment = Appointment::where('id', $id) 
            ->where('doctor_id', $doctor->id) 
            ->firstOrFail(); 
 
        $appointment->update(['status' => 'declined']); 
 
        return redirect() 
            ->route('doctor.dashboard') 
            ->with('success', 'Appointment declined.'); 
    } 
} 
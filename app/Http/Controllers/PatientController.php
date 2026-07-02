<?php
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 
use App\Models\Doctor; 
use App\Models\Patient; 
use App\Models\Appointment;

class PatientController extends Controller
{public function dashboard() 
 
    { 
        $user = Auth::user();
        $patient = $user->patient; 
        $doctors = Doctor::with('user')->get();
        $appointments = Appointment::with(['doctor.user']) 
            ->where('patient_id', $patient->id) 
            ->orderBy('appointment_time', 'asc') 
            ->get(); 
        return view('patient.dashboard', [ 
            'user'         => $user, 
            'patient'      => $patient, 
            'doctors'      => $doctors, 
            'appointments' => $appointments, 
        ]); 
    }
    public function storeAppointment(Request $request) 
    { 
        $user = Auth::user(); 
        $patient = $user->patient; 
        $validated = $request->validate([ 
            'doctor_id'        => 'required|exists:doctors,id', 
            'appointment_time' => 'required|date|after:now', 
        ]); 
        Appointment::create([ 
            'patient_id'       => $patient->id, 
            'doctor_id'        => $validated['doctor_id'], 
 
            'appointment_time' => $validated['appointment_time'], 
            'status'           => 'pending', 
        ]); 
 
        return redirect() 
            ->route('patient.dashboard') 
            ->with('success', 'Appointment booked successfully and is pending approval.'); 
    }
    public function updateAppointment(Request $request, $id) 
    { 
        $user = Auth::user(); 
        $patient = $user->patient; 
        $appointment = Appointment::where('id', $id) 
            ->where('patient_id', $patient->id) 
            ->firstOrFail(); 
        $validated = $request->validate([ 
            'doctor_id'        => 'required|exists:doctors,id', 
            'appointment_time' => 'required|date|after:now', 
        ]);  
        $appointment->update([ 
            'doctor_id'        => $validated['doctor_id'], 
            'appointment_time' => $validated['appointment_time'], 
            'status'           => 'pending',
        ]);
        return redirect() 
            ->route('patient.dashboard') 
            ->with('success', 'Appointment updated successfully.'); 
    }
    public function cancelAppointment($id) 
    { 
        $user = Auth::user(); 
        $patient = $user->patient; 
        $appointment = Appointment::where('id', $id) 
            ->where('patient_id', $patient->id) 
            ->firstOrFail(); 
        $appointment->delete(); 
        return redirect() 
            ->route('patient.dashboard') 
            ->with('success', 'Appointment cancelled successfully.'); 
    }
}

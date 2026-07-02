<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Models\Doctor; 
use App\Models\Patient; 
use App\Models\Appointment;

use App\Http\Controllers\Controller; 
use Illuminate\Support\Facades\Hash; 
use App\Models\User; 
class AdminController extends Controller 
{ 
    
    public function dashboard() 
    { 
        $doctors = Doctor::with('user')->get(); 
        $patients = Patient::with('user')->get(); 
 
        return view('admin.dashboard', [ 
            'doctors'  => $doctors, 
            'patients' => $patients, 
        ]); 
    } 
 
    public function storeDoctor(Request $request) 
    { 
        $validated = $request->validate([ 
            'name'           => 'required|string|max:255', 
            'email'          => 'required|email|unique:users,email', 
            'password'       => 'required|string|min:6', 
            'specialization' => 'required|string|max:255', 
            'license'        => 'nullable|string|max:255', 
        ]); 
 
        $user = User::create([ 
            'name'     => $validated['name'], 
            'email'    => $validated['email'], 
            'password' => Hash::make($validated['password']), 
            'role'     => 'doctor', 
        ]); 
 
        Doctor::create([
            'id'             => $user->id, 
            'specialization' => $validated['specialization'], 
            'license'        => $validated['license'] ?? null, 
        ]); 
 
        return redirect() 
            ->route('admin.dashboard') 
            ->with('success', 'Doctor created successfully.'); 
    } 

    public function updateDoctor(Request $request, $id) 
    { 
        $doctor = Doctor::with('user')->findOrFail($id); 
        $user = $doctor->user; 
 
        $validated = $request->validate([ 
            'name'           => 'required|string|max:255', 
            'email'          => 'required|email|unique:users,email,' . $user->id, 
            'password'       => 'nullable|string|min:6', 
            'specialization' => 'required|string|max:255', 
            'license'        => 'nullable|string|max:255', 
        ]); 
 
        $user->name  = $validated['name']; 
        $user->email = $validated['email']; 
        if (!empty($validated['password'])) { 
            $user->password = Hash::make($validated['password']); 
        } 
        $user->save(); 
 
        $doctor->update([ 
            'specialization' => $validated['specialization'], 
            'license'        => $validated['license'] ?? null, 
        ]); 
 
        return redirect() 
            ->route('admin.dashboard') 
            ->with('success', 'Doctor updated successfully.'); 
    } 
    public function deleteDoctor($id) 
    { 
        $doctor = Doctor::with('user')->findOrFail($id); 
        $user = $doctor->user; 
        $doctor->delete(); 
        $user->delete(); 
 
        return redirect() 
            ->route('admin.dashboard') 
            ->with('success', 'Doctor deleted successfully.'); 
    }
    public function storePatient(Request $request) 
    { 
        $validated = $request->validate([ 
            'name'      => 'required|string|max:255', 
            'email'     => 'required|email|unique:users,email', 
            'password'  => 'required|string|min:6', 
            'dob'       => 'nullable|date', 
            'insurance' => 'nullable|string|max:255', 
        ]); 
 
        $user = User::create([ 
            'name'     => $validated['name'], 
            'email'    => $validated['email'], 
            'password' => Hash::make($validated['password']), 
            'role'     => 'patient', 
        ]); 
 
        Patient::create([ 
            'id'        => $user->id, 
            'dob'       => $validated['dob'] ?? null, 
            'insurance' => $validated['insurance'] ?? null, 
        ]); 
        return redirect() 
            ->route('admin.dashboard') 
            ->with('success', 'Patient created successfully.'); 
    } 

    public function updatePatient(Request $request, $id) 
    { 
        $patient = Patient::with('user')->findOrFail($id); 
        $user = $patient->user; 
 
        $validated = $request->validate([ 
            'name'      => 'required|string|max:255', 
            'email'     => 'required|email|unique:users,email,' . $user->id, 
            'password'  => 'nullable|string|min:6', 
            'dob'       => 'nullable|date', 
            'insurance' => 'nullable|string|max:255', 
        ]); 
 
        $user->name  = $validated['name']; 
        $user->email = $validated['email']; 
        if (!empty($validated['password'])) { 
            $user->password = Hash::make($validated['password']); 
        } 
        $user->save(); 
 
        $patient->update([ 
            'dob'       => $validated['dob'] ?? null, 
            'insurance' => $validated['insurance'] ?? null, 
        ]); 
 
        return redirect() 
            ->route('admin.dashboard') 
            ->with('success', 'Patient updated successfully.'); 
    } 
 
    public function deletePatient($id) 
    { 
        $patient = Patient::with('user')->findOrFail($id); 
        $user = $patient->user; 
        Appointment::where('patient_id', $patient->id)->delete(); 
 
        $patient->delete(); 
        $user->delete(); 
 
        return redirect() 
            ->route('admin.dashboard') 
            ->with('success', 'Patient deleted successfully.'); 
    } 
}

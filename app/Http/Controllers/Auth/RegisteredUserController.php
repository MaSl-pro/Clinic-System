<?php 
 
namespace App\Http\Controllers\Auth; 
 
use App\Http\Controllers\Controller; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash; 
use App\Models\User; 
use App\Models\Patient; 
use App\Models\Doctor; 
 
class RegisteredUserController extends Controller 
{ 
    /** 
     * Show the registration form. 
     */ 
    public function showRegisterForm() 
    { 
        return view('auth.register'); 
    } 
 
    /** 
     * Handle registration request. 
     */ 
    public function register(Request $request) 
    { 
        // 1. Validate input 
        $validated = $request->validate([ 
            'name'           => 'required|string|max:255', 
            'email'          => 'required|email|unique:users,email', 
            'password'       => 'required|string|min:6', 
            'role'           => 'required|in:patient,doctor', 
            // Optional fields 
            'dob'            => 'nullable|date', 
            'insurance'      => 'nullable|string|max:255', 
            'specialization' => 'nullable|string|max:255', 
            'license'        => 'nullable|string|max:255', 
        ]); 
        
        // 2. Create base user 
        $user = User::create([ 
            'name'     => $validated['name'], 
            'email'    => $validated['email'], 
            'password' => Hash::make($validated['password']), 
            'role'     => $validated['role'], 
        ]); 
        // 3. Create role-specific profile 
        if ($validated['role'] === 'patient') { 
 
            Patient::create([ 
                'id'        => $user->id, 
                'dob'       => $validated['dob'] ?? null, 
                'insurance' => $validated['insurance'] ?? null, 
            ]); 
 
        } 
        elseif ($validated['role'] === 'doctor') { 
 
            Doctor::create([ 
                'id'             => $user->id, 
                'specialization' => $validated['specialization'] ?? null, 
                'license'        => $validated['license'] ?? null, 
            ]); 
        } 
 
        // 4. Auto-login after registration 
        Auth::login($user); 
 
        // 5. Redirect based on role 
        return redirect()->route( 
            $user->isDoctor() ? 'doctor.dashboard' : 'patient.dashboard' 
        ); 
    } 
} 
<?php 
namespace App\Http\Controllers\Auth; 
use App\Http\Controllers\Controller; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth; 
class AuthenticatedSessionController extends Controller 
{ 
    /** 
     * Show the login form. 
     */ 
    public function showLoginForm() 
    { 
        return view('auth.login'); 
    } 
 
    /** 
     * Handle an incoming login request. 
     */ 
    public function login(Request $request) 
    { 
        // 1. Validate form input 
        $credentials = $request->validate([ 
            'email'    => 'required|email', 
            'password' => 'required|string', 
        ]); 
 
        // 2. Attempt login 
        if (Auth::attempt($credentials)) { 
 
            // Regenerate session for security 
            $request->session()->regenerate(); 
 
            $user = Auth::user(); 
 
            // 3. Redirect user based on role 
            if ($user->isAdmin()) { 
                return redirect()->route('admin.dashboard'); 
            } 
 
            if ($user->isDoctor()) { 
                return redirect()->route('doctor.dashboard'); 
            } 
 
            if ($user->isPatient()) { 
                return redirect()->route('patient.dashboard'); 
            } 
        } 
 
        // 4. Authentication failed 
        return back()->withErrors([ 
            'email' => 'Invalid credentials.', 
])->withInput(); 
} 
/** 
* Logout the authenticated user. 
*/ 
public function logout(Request $request) 
{ 
Auth::logout(); 
// Invalidate session 
$request->session()->invalidate(); 
// Regenerate CSRF token 
$request->session()->regenerateToken(); 
return redirect()->route('home'); 
} 
} 
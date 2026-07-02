<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
class HomeController extends Controller
{
    public function index() 
        { 
        // If user is logged in, redirect them to their dashboard 
        if (Auth::check()) { 
 
            $user = Auth::user(); 
 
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
 
        // Otherwise, show the public home page 
        return view('home.index'); 
    } 
}

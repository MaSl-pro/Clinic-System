@extends('layouts.app') 
@section('content')  
<header> 
<h1>Register</h1> 
 
    </header> 
     
    <div id="register-form"> 
            <form method="POST" action="{{ route('register.submit') }}" onsubmit="return validateRegisterForm()">  
                @csrf 
            <label for="name">Full Name:</label> 
            <input type="text" name="name" id="name" value="{{ old('name') }}" required> 
            <label for="email">Email:</label> 
            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Enter your email" required> 
            <label for="password">Password:</label> 
            <input type="password" name="password" id="password" placeholder="Enter your password" required> 
            <label for="role">Register As:</label> 
            <select name="role" id="role" onchange="updateRole(this)"> 
                <option value="" disabled selected>Select your role</option> 
                <option value="patient">Patient</option> 
                <option value="doctor">Doctor</option> 
            </select> 
             
            <button type="submit">Register</button> 
        </form> 
        <p class="center-text">Already have an account? <a href="{{ 
route('login') }}">Login here</a></p> 
 
    </div> 
@endsection
@extends('layouts.app')
@section('content')
    <header>
        <h1>Login</h1>
    </header>
   <div>
    <div style="width: 400px; margin:0 auto;">
        @if ($errors->any())
            <p style="color:red">
                {{ $errors->first() }}
            </p>
            @endif
            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </div>
        <button type="submit">Login</button>
        </form>
    <p>Dont have an account?
        <a href="{{route('register')}}">Register</a>
    </p>
    </div>
    </div>
@endsection
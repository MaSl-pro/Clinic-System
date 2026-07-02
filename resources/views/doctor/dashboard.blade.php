@extends('layouts.app')
@section('content')
<header>
    <h1>Welcome, {{ $user->name }}</h1>
        <nav>
            <ul>
                <li>
                    <a href="{{ route('home') }}">Home</a>
                </li>
                <li>
                    <a href="#appointments">View Appointments</a>
                </li>
                <li>
                    <a href="#manage">Manage Appointments</a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}"> 
                @csrf 
                <button type="submit">Logout</button> 
                </form>
                </li>
            </ul>
        </nav>
    </header>
    <section id="doctor-profile">
        <h2>Dr. {{ $user->name }}</h2>
        <figure>
             <img src="{{ asset('doctorFigure.png') }}" 
             alt="Doctor Image" 
             id="doctor-img" 
             width="300" 
             height="200">
             <figcaption> Dr. {{ $user->name }} - {{ $doctor->specialization }}</figcaption>
        </figure>
    </section>
    <section id="appointments">
        <h2>Upcoming Approved Appointments</h2>
        <table>
            <tr>
                <th>patient</th>
                <th> date</th>
            </tr>
            @foreach ($appointments->where('status', 'approved') as $appointment) 
            <tr> 
                <td>{{ $appointment->patient->user->name }}</td> 
                <td>{{ $appointment->appointment_time }}</td> 
            </tr> 
        @endforeach
        </table>
    </section>
    <section id="manage">
        <h2>Manage Appointments</h2>
        <table>
            <tr>
                <th>patient</th>
                <th>doctor</th>
                <th>date</th>
                <th>status</th>
                <th>actions</th>
            </tr>@foreach ($appointments as $appointment)
            <tr> 
                <td>{{ $appointment->patient->user->name }}</td> 
                <td>{{ $appointment->appointment_time }}</td> 
                <td>{{ ucfirst($appointment->status) }}</td> 
                 @if ($appointment->status === 'pending') 
 
                        <form method="POST" 
                              action="{{ route('doctor.appointments.approve', 
$appointment->id) }}" 
                              style="display:inline"> 
                            @csrf 
                            <button type="submit" onclick="showApproveMessage()"> 
                                Approve 
                            </button> 
                        </form> 
 
                        <form method="POST" 
                              action="{{ route('doctor.appointments.decline', $appointment->id) }}" 
                              style="display:inline"> 
                            @csrf 
                            <button type="submit" onclick="showDeclineMessage()"> 
                                Decline 
                            </button> 
                        </form> 
 
                    @else 
                        — 
                    @endif 
 
                </td> 
            </tr> 
        @endforeach 
    </table> 
</section> 
@endsection
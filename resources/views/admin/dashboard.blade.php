@extends('layouts.app') 
 
@section('content') 
 
<header> 
    <h1>Welcome, {{ Auth::user()->name }}</h1> 
    <nav> 
        <ul> 
            <li><a href="{{ route('home') }}">Home</a></li> 
            <li><a href="#manage-doctors">Manage Doctors</a></li> 
            <li><a href="#manage-patients">Manage Patients</a></li> 
            <li> 
                <form method="POST" action="{{ route('logout') }}"> 
                    @csrf 
                    <button type="submit">Logout</button> 
                </form> 
            </li> 
        </ul> 
    </nav> 
</header> 
 <section id="manage-doctors"> 
    <h2>Manage Doctors</h2> 
    <button type="button" onclick="openAddDoctorModal()">Add Doctor</button> 
 
    <table> 
        <tr> 
            <th>Name</th> 
            <th>Specialization</th> 
            <th>Actions</th> 
        </tr> 

 
        @foreach ($doctors as $doctor) 
        <tr> 
            <td>{{ $doctor->user->name }}</td> 
            <td>{{ $doctor->specialization }}</td> 
            <td> 
                <button type="button" 
                    onclick="openUpdateDoctorModal( 
                        '{{ $doctor->id }}', 
                        '{{ $doctor->user->name }}', 
                        '{{ $doctor->user->email }}', 
                        '{{ $doctor->specialization }}' 
                    )"> 
                    Edit 
                </button> 
 
                <form method="POST" action="{{ route('admin.doctors.delete', $doctor->id) }}" style="display:inline;"> 
                    @csrf 
                    @method('DELETE') 
                    <button type="submit">Delete</button> 
                </form> 
            </td> 
        </tr> 
        @endforeach 
    </table> 
</section> 
 <section id="manage-patients"> 
    <h2>Manage Patients</h2> 
    <button type="button" onclick="openAddPatientModal()">Add Patient</button> 
 
    <table> 
        <tr> 
            <th>Name</th> 
            <th>Email</th> 
            <th>Actions</th> 
        </tr> 
 
        @foreach ($patients as $patient) 
        <tr> 
            <td>{{ $patient->user->name }}</td> 
            <td>{{ $patient->user->email }}</td> 
            <td> 

                <button type="button" 
                    onclick="openUpdatePatientModal( 
                        '{{ $patient->id }}', 
                        '{{ $patient->user->name }}', 
                        '{{ $patient->user->email }}' 
                    )"> 
                    Edit 
                </button> 
 
                <form method="POST" action="{{ route('admin.patients.delete', $patient->id) }}" style="display:inline;"> 
                    @csrf 
                    @method('DELETE') 
                    <button type="submit">Delete</button> 
                </form> 
            </td> 
        </tr> 
        @endforeach 
    </table> 
</section> 
 
<div id="add-doctor-modal" class="modal-content" style="display:none;"> 
    <h2>Add Doctor</h2> 
 
    <form method="POST" action="{{ route('admin.doctors.store') }}"> 
        @csrf 
 
        <label>Full Name</label> 
        <input type="text" name="name" required> 
 
        <label>Email</label> 
        <input type="email" name="email" required> 
 
        <label>Password</label> 
        <input type="password" name="password" required> 
 
        <label>Specialization</label> 
        <input type="text" name="specialization" required> 
        <label>Medical License Number</label>
        <input type="text" name="license" required>
        <button type="submit">Add Doctor</button> 
        <button type="button" onclick="closeAddDoctorModal()">Close</button> 
    </form> 
</div> 
 
 <div id="update-doctor-modal" class="modal-content" style="display:none;"> 
    <h2>Update Doctor</h2> 
 
    <form method="POST" id="update-doctor-form" data-base-url="/admin/doctors"> 
        @csrf 
        @method('PUT') 
 
        <label>Full Name</label> 
        <input type="text" name="name" id="doctor-name-update" required> 
 
        <label>Email</label> 
        <input type="email" name="email" id="doctor-email-update" required> 
 
        <label>Specialization</label> 
        <input type="text" name="specialization" id="doctor-specialization-update" required> 
 
        <label>Medical License Number</label>
        <input type="text" name="license" required>
        <button type="submit">Update</button> 
        <button type="button" onclick="closeUpdateDoctorModal()">Close</button> 
    </form> 
</div> 
 <div id="add-patient-modal" class="modal-content" style="display:none;"> 
    <h2>Add Patient</h2> 
 
    <form method="POST" action="{{ route('admin.patients.store') }}"> 
        @csrf 
 
        <label>Full Name</label> 
        <input type="text" name="name" required> 
 
        <label>Email</label> 
        <input type="email" name="email" required> 
 
        <label>Password</label> 
        <input type="password" name="password" required> 
 
        <button type="submit">Add Patient</button> 
        <button type="button" onclick="closeAddPatientModal()">Close</button> 
    </form> 
</div> 
 
<div id="update-patient-modal" class="modal-content" style="display:none;"> 
    <h2>Update Patient</h2> 
 
    <form method="POST" id="update-patient-form" data-base-url="/admin/patients"> 
        @csrf 
        @method('PUT') 
 
        <label>Full Name</label> 
        <input type="text" name="name" id="patient-name-update" required> 
 
        <label>Email</label> 
        <input type="email" name="email" id="patient-email-update" required> 
 
        <button type="submit">Update</button> 
        <button type="button" onclick="closeUpdatePatientModal()">Close</button> 
    </form> 
</div> 
 
@endsection
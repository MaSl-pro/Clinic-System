@extends('layouts.app') 
@section('content') 
            <header>
                <h1>Welcome to our clinic</h1>
                <nav>
                    <ul type="disc">
                        <li>
                            <a href="#intro">About Us</a>
                        </li>
                        <li>
                            <a href="#intro-video">View Us</a>
                        </li>
                        <li>
                            <a href="#appointments-info">Meet our Doctors</a>
                        </li>
                        <li>
                            <a href="#clinc-stats">Our clinic at a Glance</a>
                        </li>
                        <li>
                            <a href="/login">LogIn</a>
                        </li>
                        <li>
                            <a href="/register">Register</a>
                        </li>
                    </ul>
                </nav>
            </header>
            <section id="intro">
                <h2>
                    About our clinics
                </h2>
                <p>
                    We offer a range of medical services to ensure your health is in the best hands.
                    Whether you are visitng for a routine check-up or specilized care, our experineced
                    staff is here to assist you.
                </p>
                <h3>
                    Our services includes:
                </h3>
                <ul type="disc">
                    <li>
                        General check-ups
                    </li>
                    <li>
                        Pediatric care
                    </li>
                    <li>
                        Cardiology
                    </li>
                    <li>
                        Orthopedics
                    </li>
                    <li>
                        Dermatology
                    </li>
                </ul>

            </section>
            <section id="intro-video">
                <h2> Watch our Introduction Video</h2>
                <p>
                    Learn more about our clinic and the services we offer through this introductory video:
                </p>
                <div align="center">
                    <video width="640" height="360" controls>
                        <source src="clinc-intro.mp4" />
                        Your browser doesnt support this video Tag.
                    </video>
                </div>
            </section>
            <section id="appointment-info">
                <h2>Book your appointment</h2>
                <p>Booking an appointment with us is easy! Choose a Doctor and any time that works best for you.</p>
                <h3>
                    Available Doctors:
                </h3>
                <select id="doctor" onchange="showDoctorInfo(this.value)">
    <option value="">Select a Doctor</option>
    <option value="dr_smith">Dr. Smith</option>
    <option value="dr_jones">Dr. Jones</option>
</select>
            </section>
            <section id="clinic-stats">
                <h2>Our clinic At A Glance</h2>
                <p>Here are some quick facts about our clinic:</p>
                <table>
                    <tr>
                        <th>Stat</th>
                        <th>Number</th>
                    </tr>
                    <tr>
                        <td>Doctors</td>
                        <td>10</td>
                    </tr>
                    <tr>
                        <td>
                            Pateints Treated
                        </td>
                        <td>5000+</td>
                    </tr>
                    <tr>
                        <td>
                            Years of Service
                        </td>
                        <td>15</td>
                    </tr>
                </table>
            </section>
@endsection 
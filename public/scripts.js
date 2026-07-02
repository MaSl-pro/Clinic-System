function validateRegisterForm() {
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const role = document.getElementById('role').value;
    if (!name || !password || !role || !email) {
        alert('please fill in the form!');
        return false;
    }
    if (password.length < 6) {
        alert("password is less than 6 digits");
        return false;
    }
    alert(`registeration successful!\n name: ${name} \n email: ${email}\n role: ${role}`);
}
const doctors = {
    'dr_smith': {
        name: 'dr.smith',
        specialization: 'cardiology',
        bio: 'specialises in heart conditions with 10 years of experince'
    },
    'dr_jones': {

        name: 'dr.jones',
        specialization: 'pediatrics',
        bio: 'child specialist with a gentle appraoch to care'
    }
};

window.onload = function () {
    const doctorselect = document.getElementById('doctor');
    const doctorinfo = document.createElement('div');
    doctorinfo.id = 'doctor-info';
    doctorselect.insertAdjacentElement('afterend', doctorinfo);
};

function showDoctorInfo(selectedDoctor) {
    const doctorinfo = document.getElementById('doctor-info');
    if (selectedDoctor && doctors[selectedDoctor]) {
        const doc = doctors[selectedDoctor];
        doctorinfo.innerHTML = `<h3> ${doc.name} </h3> 
        <p> <strong> specialization:</strong> ${doc.specialization}</p>
        <p>${doc.bio}</p>`;
    }
    else {
        doctorinfo.innerHTML = '';
    }
}
function validateAppointment(dateInput) {
    const selectDate = new Date(dateInput.value);
    const today = new Date()
    today.setHours(0, 0, 0, 0)
    dateInput.setCustomValidity('')
    if (selectDate < today) {
        dateInput.setCustomValidity('cannot book appointments in the past')
        dateInput.reportValidity();
        dateInput.value = ''
    }
    else if (selectDate.getDay() === 0 || selectDate.getDay() === 6) {
        dateInput.setCustomValidity('clinic is closed on weekends');
        dateInput.reportValidity();
        dateInput.value = ''
    }
}
function updateRole(selectElement) {
    let roleSpecificField = document.getElementById('role-specific-fields')
    if (!roleSpecificField) {
        roleSpecificField = document.createElement('div')
        roleSpecificField.id = 'role-specific-fields'
        selectElement.insertAdjacentElement('afterend', roleSpecificField)
    }
    roleSpecificField.innerHTML = ''
    if (selectElement.value === 'doctor') {
        roleSpecificField.innerHTML =
            `<lable for="specialization"> Specialization</lable>
        <input type="text" id='specialization' name='specialization' required>
        <lable for='license'>Medical License#:</lable>
        <input type = 'text' id = 'license' name = 'license' required >`
    }
    else if (selectElement.value === 'patient') {
        roleSpecificField.innerHTML =
            `<lable for='insurance'>Insurance Provider</lable>
        <input type='text' id='insurance' name='insurance'>
        <lable for='dob'>Date of Birth</lable>
        <input type='date' id='dob' name='dob' required>`
    }
}
function showBookConfirmation() {
    let doctor = document.getElementById("doctor").value;
    let date = document.getElementById("date").value;
    if (doctor && date) {
        alert(`Appointment booked with ${doctor.replace("_", " ")} on ${date}!`);
    }
    else {
        alert("Please select both a doctor and a date");
    }
}
function showDeleteConfirmation() {
    alert(`Your appointment has been deleted.`);
}
function showUpdateConfirmation() {
    alert("your appointment has been updated.");
}
function closeUpdateModal() {
    document.getElementById("update-modal").style.display = "none";
}
function openUpdateModal(appointmentID, doctor, date) {
    console.log('Function called!');
    document.getElementById("update-modal").style.display = "block";
    document.getElementById("appointment_id_update").value = appointmentID;
    document.getElementById("doctor_update").value = doctor;
    document.getElementById("date_update").value = date;
    document.getElementById('update-form').action = '/patient/appointments/' + appointmentID;
}
function ShowApprovedMessage() {
    alert("The appointment is approved.");
}
function ShowDeclineMessage() {
    alert("The appointment is declined.");
}
function closeAllModals() {
    closeAddPatientModal();
    closeAddDoctorModal();
    closeUpdateDoctorModal();
    closeUpdatePatientModal();
}
function openAddPatientModal() {
    closeAllModals();
    document.getElementById("add-patient-modal").style.display = "block";
}
function closeAddPatientModal() {
    document.getElementById("add-patient-modal").style.display = "none";
}
function openAddDoctorModal() {
    closeAllModals();
    document.getElementById("add-doctor-modal").style.display = "block";
}
function closeAddDoctorModal() {
    document.getElementById("add-doctor-modal").style.display = "none";
}
function closeUpdateDoctorModal() {
    document.getElementById("update-doctor-modal").style.display = "none";
}
function closeUpdatePatientModal() {
    document.getElementById("update-patient-modal").style.display = "none";
}
function openUpdateDoctorModal(doctorId, name, email, specialization) {
    closeAllModals();
    document.getElementById('update-doctor-form').action = '/admin/doctors/' + doctorId;
    document.getElementById('doctor-name-update').value = name;
    document.getElementById('doctor-email-update').value = email;
    document.getElementById('doctor-specialization-update').value = specialization;
    document.getElementById("update-doctor-modal").style.display = "block";
}
function openUpdatePatientModal(patientId, name, email) {
    closeAllModals();
    document.getElementById('update-patient-form').action = '/admin/patients/' + patientId;
    document.getElementById('patient-name-update').value = name;
    document.getElementById('patient-email-update').value = email;
    document.getElementById("update-patient-modal").style.display = "block";
}
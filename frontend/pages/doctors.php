
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$adminName = htmlspecialchars(
    $_SESSION['full_name'] ?? 'Administrator',
    ENT_QUOTES,
    'UTF-8'
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS | Doctors</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body class="dashboard-page">

<div class="dashboard-layout">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="sidebar-logo">✚</span>
            <h2>HMS <small>Hospital System</small></h2>
        </div>

        <p class="menu-label">MAIN MENU</p>

        <nav class="sidebar-nav">
            <a class="nav-link" href="../dashboard/index.php">▦ Dashboard</a>
            <a class="nav-link" href="patients.php">♙ Patients</a>
            <a class="nav-link active" href="doctors.php">⚕ Doctors</a>
            <a class="nav-link" href="departments.php">▤ Departments</a>
            <a class="nav-link" href="appointments.php">▦ Appointments</a>
            <a class="nav-link" href="rooms.php">▣ Rooms</a>
            <a class="nav-link" href="admissions.php">▤ Admissions</a>
            <a class="nav-link" href="payments.php">＄ Payments</a>
            <a class="nav-link" href="users.php">♙ Users</a>
        </nav>

        <a class="logout-link" href="../../api/auth/logout.php">↪ Logout</a>
    </aside>

    <main class="dashboard-main">

        <header class="dashboard-header">
            <div>
                <h1>Doctors Management</h1>
                <p>Manage hospital doctors and their specializations.</p>
            </div>

            <div class="profile">
                <div class="profile-avatar">A</div>
                <div>
                    <strong><?= $adminName ?></strong>
                    <small>Administrator</small>
                </div>
            </div>
        </header>

        <section class="dashboard-panel">

            <div class="panel-heading">
                <div>
                    <h2>All Doctors</h2>
                    <span id="doctorTotal">Loading doctors...</span>
                </div>

                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <button class="signin-button"
                        style="width:auto;margin:0;padding:12px 20px;background:#64748b"
                        onclick="loadDoctors()">
                        ↻ Refresh
                    </button>

                    <button class="signin-button"
                        style="width:auto;margin:0;padding:12px 20px"
                        onclick="openDoctorForm()">
                        + Add Doctor
                    </button>
                </div>
            </div>

            <input
                type="search"
                id="doctorSearch"
                placeholder="Search by name, phone, email or specialization..."
                style="width:100%;padding:14px;border:1px solid #dce4ed;border-radius:9px;margin-bottom:20px"
            >

            <!-- ADD DOCTOR MODAL -->
            <div id="doctorModal" class="patient-modal">
                <form id="addDoctorForm" class="patient-form">

                    <h2>Register New Doctor</h2>

                    <div class="patient-form-grid">

                        <div>
                            <label>First Name *</label>
                            <input name="first_name" maxlength="50" required>
                        </div>

                        <div>
                            <label>Last Name *</label>
                            <input name="last_name" maxlength="50" required>
                        </div>

                        <div>
                            <label>Gender *</label>
                            <select name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>

                        <div>
                            <label>Phone</label>
                            <input name="phone" maxlength="20">
                        </div>

                        <div>
                            <label>Email</label>
                            <input type="email" name="email" maxlength="100">
                        </div>

                        <div>
                            <label>Specialization *</label>
                            <input name="specialization" maxlength="100"
                                placeholder="e.g. Cardiologist" required>
                        </div>

                        <div>
                            <label>Department</label>
                            <select name="department_id">
                                <option value="">Select Department</option>
                                <option value="1">Cardiology</option>
                                <option value="2">Neurology</option>
                                <option value="3">Pediatrics</option>
                                <option value="4">Dentistry</option>
                                <option value="5">Emergency</option>
                            </select>
                        </div>

                        <div>
                            <label>Status</label>
                            <select name="status">
                                <option value="Active">Active</option>
                                <option value="Not Active">Not Active</option>
                            </select>
                        </div>

                    </div>

                    <p id="addDoctorMessage"></p>

                    <div class="patient-form-actions">
                        <button type="button" class="cancel-button"
                            onclick="closeDoctorForm()">Cancel</button>

                        <button type="submit" class="signin-button">
                            Save Doctor
                        </button>
                    </div>

                </form>
            </div>

            <!-- EDIT DOCTOR MODAL -->
            <div id="editDoctorModal" class="patient-modal">
                <form id="editDoctorForm" class="patient-form">

                    <h2>Edit Doctor Information</h2>

                    <input type="hidden" name="doctor_id">

                    <div class="patient-form-grid">

                        <div>
                            <label>First Name *</label>
                            <input name="first_name" maxlength="50" required>
                        </div>

                        <div>
                            <label>Last Name *</label>
                            <input name="last_name" maxlength="50" required>
                        </div>

                        <div>
                            <label>Gender *</label>
                            <select name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>

                        <div>
                            <label>Phone</label>
                            <input name="phone" maxlength="20">
                        </div>

                        <div>
                            <label>Email</label>
                            <input type="email" name="email" maxlength="100">
                        </div>

                        <div>
                            <label>Specialization *</label>
                            <input name="specialization" maxlength="100" required>
                        </div>

                        <div>
                            <label>Department</label>
                            <select name="department_id">
                                <option value="">Select Department</option>
                                <option value="1">Cardiology</option>
                                <option value="2">Neurology</option>
                                <option value="3">Pediatrics</option>
                                <option value="4">Dentistry</option>
                                <option value="5">Emergency</option>
                            </select>
                        </div>

                        <div>
                            <label>Status</label>
                            <select name="status">
                                <option value="Active">Active</option>
                                <option value="Not Active">Not Active</option>
                            </select>
                        </div>

                    </div>

                    <p id="editDoctorMessage"></p>

                    <div class="patient-form-actions">
                        <button type="button" class="cancel-button"
                            onclick="closeEditDoctorForm()">Cancel</button>

                        <button type="submit" class="signin-button">
                            Save Changes
                        </button>
                    </div>

                </form>
            </div>

            <p id="doctorMessage" style="margin-bottom:15px;color:#b42318"></p>

            <!-- DOCTORS TABLE -->
            <div class="table-container" style="overflow-x:auto">
                <table style="width:100%;border-collapse:collapse;text-align:left">
                    <thead>
                        <tr>
                            <th style="padding:15px">ID</th>
                            <th style="padding:15px">Doctor Name</th>
                            <th style="padding:15px">Gender</th>
                            <th style="padding:15px">Phone</th>
                            <th style="padding:15px">Email</th>
                            <th style="padding:15px">Specialization</th>
                            <th style="padding:15px">Department</th>
                            <th style="padding:15px">Status</th>
                            <th style="padding:15px">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="doctorsTable">
                        <tr>
                            <td colspan="9" style="padding:20px;text-align:center">
                                Loading doctors...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>

        <footer class="dashboard-footer">
            Hospital Management System © 2026
        </footer>

    </main>
</div>

<script>
let doctors = [];

const departmentNames = {
    1: "Cardiology",
    2: "Neurology",
    3: "Pediatrics",
    4: "Dentistry",
    5: "Emergency"
};

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}

/* LOAD DOCTORS */
async function loadDoctors() {
    const table = document.getElementById("doctorsTable");
    const message = document.getElementById("doctorMessage");

    table.innerHTML = '<tr><td colspan="9">Loading...</td></tr>';
    message.textContent = "";

    try {
        const response = await fetch("../../api/doctors/index.php", {
            credentials: "same-origin"
        });

        const result = await response.json();

        if (!response.ok || !result.success || !Array.isArray(result.data)) {
            throw new Error(result.message || "Unable to load doctors.");
        }

        doctors = result.data;

        document.getElementById("doctorTotal").textContent =
            doctors.length + " registered doctors";

        displayDoctors(doctors);

    } catch (error) {
        table.innerHTML = "";
        message.textContent = error.message;
        document.getElementById("doctorTotal").textContent =
            "Unable to load records";
    }
}

/* DISPLAY DOCTORS */
function displayDoctors(records) {
    const table = document.getElementById("doctorsTable");

    if (records.length === 0) {
        table.innerHTML =
            '<tr><td colspan="9" style="padding:20px;text-align:center">No doctors found.</td></tr>';
        return;
    }

    table.innerHTML = records.map(doctor => {
        const id = Number(doctor.doctor_id);
        const department = departmentNames[doctor.department_id] || "Unassigned";

        return `
            <tr>
                <td style="padding:15px">${escapeHTML(doctor.doctor_id)}</td>
                <td style="padding:15px">${escapeHTML(doctor.first_name)} ${escapeHTML(doctor.last_name)}</td>
                <td style="padding:15px">${escapeHTML(doctor.gender)}</td>
                <td style="padding:15px">${escapeHTML(doctor.phone)}</td>
                <td style="padding:15px">${escapeHTML(doctor.email)}</td>
                <td style="padding:15px">${escapeHTML(doctor.specialization)}</td>
                <td style="padding:15px">${escapeHTML(department)}</td>
                <td style="padding:15px">${escapeHTML(doctor.status)}</td>

                <td style="padding:15px;white-space:nowrap">
                    <button type="button"
                        onclick="editDoctor(${id})"
                        style="background:#0875c1;color:white;border:0;padding:8px 12px;border-radius:6px;cursor:pointer">
                        Edit
                    </button>

                    <button type="button"
                        onclick="deleteDoctor(${id})"
                        style="background:#dc3545;color:white;border:0;padding:8px 12px;border-radius:6px;cursor:pointer">
                        Delete
                    </button>
                </td>
            </tr>
        `;
    }).join("");
}

/* OPEN ADD FORM */
function openDoctorForm() {
    document.getElementById("doctorModal").style.display = "flex";
}

/* CLOSE ADD FORM */
function closeDoctorForm() {
    document.getElementById("doctorModal").style.display = "none";
    document.getElementById("addDoctorForm").reset();
    document.getElementById("addDoctorMessage").textContent = "";
}

/* ADD DOCTOR */
document.getElementById("addDoctorForm").addEventListener("submit", async function(event) {
    event.preventDefault();

    const data = Object.fromEntries(new FormData(this).entries());
    const message = document.getElementById("addDoctorMessage");
    const button = this.querySelector('button[type="submit"]');

    button.disabled = true;
    button.textContent = "Saving...";
    message.textContent = "";

    try {
        const response = await fetch("../../api/doctors/create.php", {
            method: "POST",
            credentials: "same-origin",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not register doctor.");
        }

        alert("Doctor registered successfully!");

        closeDoctorForm();
        document.getElementById("doctorSearch").value = "";

        await loadDoctors();

    } catch (error) {
        message.textContent = error.message;

    } finally {
        button.disabled = false;
        button.textContent = "Save Doctor";
    }
});

/* OPEN EDIT FORM */
function editDoctor(doctorId) {
    const doctor = doctors.find(
        item => Number(item.doctor_id) === Number(doctorId)
    );

    if (!doctor) {
        alert("Doctor not found.");
        return;
    }

    const form = document.getElementById("editDoctorForm");

    form.elements["doctor_id"].value = doctor.doctor_id;
    form.elements["first_name"].value = doctor.first_name ?? "";
    form.elements["last_name"].value = doctor.last_name ?? "";
    form.elements["gender"].value = doctor.gender ?? "";
    form.elements["phone"].value = doctor.phone ?? "";
    form.elements["email"].value = doctor.email ?? "";
    form.elements["specialization"].value = doctor.specialization ?? "";
    form.elements["department_id"].value = doctor.department_id ?? "";
    form.elements["status"].value = doctor.status ?? "Active";

    document.getElementById("editDoctorMessage").textContent = "";
    document.getElementById("editDoctorModal").style.display = "flex";
}

/* CLOSE EDIT FORM */
function closeEditDoctorForm() {
    document.getElementById("editDoctorModal").style.display = "none";
    document.getElementById("editDoctorForm").reset();
    document.getElementById("editDoctorMessage").textContent = "";
}

/* UPDATE DOCTOR */
document.getElementById("editDoctorForm").addEventListener("submit", async function(event) {
    event.preventDefault();

    const data = Object.fromEntries(new FormData(this).entries());
    const message = document.getElementById("editDoctorMessage");
    const button = this.querySelector('button[type="submit"]');

    button.disabled = true;
    button.textContent = "Updating...";
    message.textContent = "";

    try {
        const response = await fetch("../../api/doctors/update.php", {
            method: "PUT",
            credentials: "same-origin",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not update doctor.");
        }

        alert("Doctor updated successfully!");

        closeEditDoctorForm();
        await loadDoctors();

    } catch (error) {
        message.textContent = error.message;

    } finally {
        button.disabled = false;
        button.textContent = "Save Changes";
    }
});

/* DELETE DOCTOR */
async function deleteDoctor(doctorId) {
    const doctor = doctors.find(
        item => Number(item.doctor_id) === Number(doctorId)
    );

    if (!doctor) {
        alert("Doctor not found.");
        return;
    }

    const confirmed = confirm(
        "Are you sure you want to delete Dr. " +
        doctor.first_name + " " + doctor.last_name + "?"
    );

    if (!confirmed) return;

    try {
        const response = await fetch("../../api/doctors/remove.php", {
            method: "DELETE",
            credentials: "same-origin",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({
                doctor_id: doctorId
            })
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not delete doctor.");
        }

        alert("Doctor deleted successfully!");

        await loadDoctors();

    } catch (error) {
        alert(error.message);
    }
}

/* SEARCH DOCTORS */
document.getElementById("doctorSearch").addEventListener("input", function() {
    const search = this.value.toLowerCase();

    const filtered = doctors.filter(doctor => {
        const department = departmentNames[doctor.department_id] || "";

        return [
            doctor.first_name,
            doctor.last_name,
            doctor.phone,
            doctor.email,
            doctor.specialization,
            department,
            doctor.status
        ].some(value =>
            String(value ?? "").toLowerCase().includes(search)
        );
    });

    displayDoctors(filtered);
});

/* INITIAL LOAD */
loadDoctors();
</script>

</body>
</html>

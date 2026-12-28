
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
    <title>HMS | Patients</title>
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
            <a class="nav-link active" href="patients.php">♙ Patients</a>
            <a class="nav-link" href="doctors.php">⚕ Doctors</a>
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
                <h1>Patients Management</h1>
                <p>Manage and view registered hospital patients.</p>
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
                    <h2>All Patients</h2>
                    <span id="patientTotal">Loading patients...</span>
                </div>

                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <button class="signin-button"
                        style="width:auto;margin:0;padding:12px 20px;background:#64748b"
                        onclick="loadPatients()">
                        ↻ Refresh
                    </button>

                    <button class="signin-button"
                        style="width:auto;margin:0;padding:12px 20px"
                        onclick="openPatientForm()">
                        + Add Patient
                    </button>
                </div>
            </div>

            <input
                type="search"
                id="patientSearch"
                placeholder="Search by name, phone or email..."
                style="width:100%;padding:14px;border:1px solid #dce4ed;border-radius:9px;margin-bottom:20px"
            >

            <!-- ADD PATIENT MODAL -->
            <div id="patientModal" class="patient-modal">
                <form id="addPatientForm" class="patient-form">

                    <h2>Register New Patient</h2>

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
                            <label>Date of Birth</label>
                            <input type="date" name="date_of_birth">
                        </div>

                        <div>
                            <label>Phone *</label>
                            <input name="phone" maxlength="20" required>
                        </div>

                        <div>
                            <label>Email</label>
                            <input type="email" name="email" maxlength="100">
                        </div>

                        <div>
                            <label>Address</label>
                            <input name="address" maxlength="255">
                        </div>

                        <div>
                            <label>Blood Group</label>
                            <select name="blood_group">
                                <option value="">Select Blood Group</option>
                                <option>A+</option>
                                <option>A-</option>
                                <option>B+</option>
                                <option>B-</option>
                                <option>AB+</option>
                                <option>AB-</option>
                                <option>O+</option>
                                <option>O-</option>
                            </select>
                        </div>
                    </div>

                    <p id="addPatientMessage"></p>

                    <div class="patient-form-actions">
                        <button type="button" class="cancel-button"
                            onclick="closePatientForm()">Cancel</button>

                        <button type="submit" class="signin-button">
                            Save Patient
                        </button>
                    </div>

                </form>
            </div>

            <!-- EDIT PATIENT MODAL -->
            <div id="editPatientModal" class="patient-modal">
                <form id="editPatientForm" class="patient-form">

                    <h2>Edit Patient Information</h2>

                    <input type="hidden" name="patient_id">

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
                            <label>Date of Birth</label>
                            <input type="date" name="date_of_birth">
                        </div>

                        <div>
                            <label>Phone *</label>
                            <input name="phone" maxlength="20" required>
                        </div>

                        <div>
                            <label>Email</label>
                            <input type="email" name="email" maxlength="100">
                        </div>

                        <div>
                            <label>Address</label>
                            <input name="address" maxlength="255">
                        </div>

                        <div>
                            <label>Blood Group</label>
                            <select name="blood_group">
                                <option value="">Select Blood Group</option>
                                <option>A+</option>
                                <option>A-</option>
                                <option>B+</option>
                                <option>B-</option>
                                <option>AB+</option>
                                <option>AB-</option>
                                <option>O+</option>
                                <option>O-</option>
                            </select>
                        </div>
                    </div>

                    <p id="editPatientMessage"></p>

                    <div class="patient-form-actions">
                        <button type="button" class="cancel-button"
                            onclick="closeEditForm()">Cancel</button>

                        <button type="submit" class="signin-button">
                            Save Changes
                        </button>
                    </div>

                </form>
            </div>

            <p id="patientMessage" style="margin-bottom:15px;color:#b42318"></p>

            <!-- PATIENT TABLE -->
            <div class="table-container" style="overflow-x:auto">
                <table style="width:100%;border-collapse:collapse;text-align:left">
                    <thead>
                        <tr>
                            <th style="padding:15px">ID</th>
                            <th style="padding:15px">Patient Name</th>
                            <th style="padding:15px">Gender</th>
                            <th style="padding:15px">Phone</th>
                            <th style="padding:15px">Email</th>
                            <th style="padding:15px">Address</th>
                            <th style="padding:15px">Blood Group</th>
                            <th style="padding:15px">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="patientsTable">
                        <tr>
                            <td colspan="8" style="padding:20px;text-align:center">
                                Loading patient records...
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
let patients = [];

/* LOAD PATIENTS */
async function loadPatients() {
    const table = document.getElementById("patientsTable");
    const message = document.getElementById("patientMessage");

    table.innerHTML = '<tr><td colspan="8">Loading...</td></tr>';
    message.textContent = "";

    try {
        const response = await fetch("../../api/patients/index.php", {
            credentials: "same-origin"
        });

        const result = await response.json();

        if (!response.ok || !result.success || !Array.isArray(result.data)) {
            throw new Error(result.message || "Unable to load patients.");
        }

        patients = result.data;

        document.getElementById("patientTotal").textContent =
            patients.length + " registered patients";

        displayPatients(patients);

    } catch (error) {
        table.innerHTML = "";
        message.textContent = error.message;
    }
}

/* DISPLAY PATIENTS */
function displayPatients(records) {
    const table = document.getElementById("patientsTable");

    if (records.length === 0) {
        table.innerHTML =
            '<tr><td colspan="8" style="padding:20px;text-align:center">No patients found.</td></tr>';
        return;
    }

    table.innerHTML = records.map(patient => `
        <tr>
            <td style="padding:15px">${escapeHTML(patient.patient_id)}</td>
            <td style="padding:15px">${escapeHTML(patient.first_name)} ${escapeHTML(patient.last_name)}</td>
            <td style="padding:15px">${escapeHTML(patient.gender)}</td>
            <td style="padding:15px">${escapeHTML(patient.phone)}</td>
            <td style="padding:15px">${escapeHTML(patient.email)}</td>
            <td style="padding:15px">${escapeHTML(patient.address)}</td>
            <td style="padding:15px">${escapeHTML(patient.blood_group)}</td>

            <td style="padding:15px;white-space:nowrap">
                <button type="button"
                    onclick="editPatient(${Number(patient.patient_id)})"
                    style="background:#0875c1;color:white;border:0;padding:8px 12px;border-radius:6px;cursor:pointer">
                    Edit
                </button>

                <button type="button"
                    onclick="deletePatient(${Number(patient.patient_id)})"
                    style="background:#dc3545;color:white;border:0;padding:8px 12px;border-radius:6px;cursor:pointer">
                    Delete
                </button>
            </td>
        </tr>
    `).join("");
}

/* ESCAPE HTML */
function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}

/* OPEN ADD FORM */
function openPatientForm() {
    document.getElementById("patientModal").style.display = "flex";
}

/* CLOSE ADD FORM */
function closePatientForm() {
    document.getElementById("patientModal").style.display = "none";
    document.getElementById("addPatientForm").reset();
    document.getElementById("addPatientMessage").textContent = "";
}

/* REGISTER PATIENT */
document.getElementById("addPatientForm").addEventListener("submit", async function(event) {
    event.preventDefault();

    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    const message = document.getElementById("addPatientMessage");
    const button = this.querySelector('button[type="submit"]');

    button.disabled = true;
    button.textContent = "Saving...";
    message.textContent = "";

    try {
        const response = await fetch("../../api/patients/create.php", {
            method: "POST",
            credentials: "same-origin",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not register patient.");
        }

        alert("Patient registered successfully!");

        closePatientForm();
        document.getElementById("patientSearch").value = "";
        await loadPatients();

    } catch (error) {
        message.textContent = error.message;

    } finally {
        button.disabled = false;
        button.textContent = "Save Patient";
    }
});

/* OPEN EDIT FORM */
function editPatient(patientId) {
    const patient = patients.find(
        item => Number(item.patient_id) === Number(patientId)
    );

    if (!patient) {
        alert("Patient not found.");
        return;
    }

    const form = document.getElementById("editPatientForm");

    form.elements["patient_id"].value = patient.patient_id;
    form.elements["first_name"].value = patient.first_name ?? "";
    form.elements["last_name"].value = patient.last_name ?? "";
    form.elements["gender"].value = patient.gender ?? "";
    form.elements["date_of_birth"] = form.elements["date_of_birth"];
    form.elements["date_of_birth"].value = patient.date_of_birth ?? "";
    form.elements["phone"].value = patient.phone ?? "";
    form.elements["email"].value = patient.email ?? "";
    form.elements["address"].value = patient.address ?? "";
    form.elements["blood_group"].value = patient.blood_group ?? "";

    document.getElementById("editPatientMessage").textContent = "";
    document.getElementById("editPatientModal").style.display = "flex";
}

/* CLOSE EDIT FORM */
function closeEditForm() {
    document.getElementById("editPatientModal").style.display = "none";
    document.getElementById("editPatientForm").reset();
    document.getElementById("editPatientMessage").textContent = "";
}

/* UPDATE PATIENT */
document.getElementById("editPatientForm").addEventListener("submit", async function(event) {
    event.preventDefault();

    const formData = new FormData(this);
    const data = Object.fromEntries(formData.entries());
    const message = document.getElementById("editPatientMessage");
    const button = this.querySelector('button[type="submit"]');

    button.disabled = true;
    button.textContent = "Updating...";
    message.textContent = "";

    try {
        const response = await fetch("../../api/patients/update.php", {
            method: "PUT",
            credentials: "same-origin",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not update patient.");
        }

        alert("Patient updated successfully!");

        closeEditForm();
        await loadPatients();

    } catch (error) {
        message.textContent = error.message;

    } finally {
        button.disabled = false;
        button.textContent = "Save Changes";
    }
});

/* DELETE PATIENT */
async function deletePatient(patientId) {
    const patient = patients.find(
        item => Number(item.patient_id) === Number(patientId)
    );

    if (!patient) {
        alert("Patient not found.");
        return;
    }

    const confirmed = confirm(
        "Are you sure you want to delete " +
        patient.first_name + " " + patient.last_name + "?"
    );

    if (!confirmed) return;

    try {
        const response = await fetch("../../api/patients/delete.php", {
            method: "DELETE",
            credentials: "same-origin",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify({
                patient_id: patientId
            })
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Could not delete patient.");
        }

        alert("Patient deleted successfully!");

        await loadPatients();

    } catch (error) {
        alert(error.message);
    }
}

/* SEARCH PATIENTS */
document.getElementById("patientSearch").addEventListener("input", function() {
    const search = this.value.toLowerCase();

    const filtered = patients.filter(patient =>
        [
            patient.first_name,
            patient.last_name,
            patient.phone,
            patient.email
        ].some(value => String(value ?? "").toLowerCase().includes(search))
    );

    displayPatients(filtered);
});

/* INITIAL LOAD */
loadPatients();
</script>

</body>
</html>

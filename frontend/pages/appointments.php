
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
    <title>HMS | Appointments</title>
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
            <a class="nav-link" href="doctors.php">⚕ Doctors</a>
            <a class="nav-link" href="departments.php">▤ Departments</a>
            <a class="nav-link active" href="appointments.php">▦ Appointments</a>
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
                <h1>Appointments Management</h1>
                <p>Schedule and manage hospital appointments.</p>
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
                    <h2>All Appointments</h2>
                    <span id="appointmentCount">Loading appointments...</span>
                </div>

                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <button type="button" class="signin-button"
                        style="width:auto;margin:0;padding:12px 20px;background:#64748b"
                        onclick="loadAppointments()">
                        ↻ Refresh
                    </button>

                    <button type="button" class="signin-button"
                        style="width:auto;margin:0;padding:12px 20px"
                        onclick="openAddModal()">
                        + Add Appointment
                    </button>
                </div>
            </div>

            <div class="appointment-toolbar">
                <input type="search" id="searchAppointments"
                    placeholder="Search by patient, doctor, date or status...">
            </div>

            <p id="appointmentMessage"></p>

            <div class="appointment-table-wrapper">
                <table class="appointment-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient ID</th>
                            <th>Doctor ID</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="appointmentTableBody">
                        <tr><td colspan="8">Loading...</td></tr>
                    </tbody>
                </table>
            </div>

        </section>

        <footer class="dashboard-footer">
            Hospital Management System © 2026
        </footer>

    </main>
</div>

<div class="appointment-modal" id="appointmentModal">
    <form class="appointment-form" id="appointmentForm">
        <h2 id="modalTitle">Add Appointment</h2>

        <input type="hidden" id="appointment_id">

        <div class="appointment-grid">
            <div>
                <label for="patient_id">Patient ID *</label>
                <input type="number" id="patient_id" min="1" required>
            </div>

            <div>
                <label for="doctor_id">Doctor ID *</label>
                <input type="number" id="doctor_id" min="1" required>
            </div>

            <div>
                <label for="appointment_date">Appointment Date *</label>
                <input type="date" id="appointment_date" required>
            </div>

            <div>
                <label for="appointment_time">Appointment Time *</label>
                <input type="time" id="appointment_time" required>
            </div>

            <div>
                <label for="status">Status</label>
                <select id="status">
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>

            <div>
                <label for="reason">Reason</label>
                <textarea id="reason" maxlength="255"
                    placeholder="Reason for appointment"></textarea>
            </div>
        </div>

        <p id="appointmentFormMessage"></p>

        <div class="appointment-actions">
            <button type="button" class="appointment-cancel"
                onclick="closeModal()">Cancel</button>
            <button type="submit" class="appointment-save">
                Save Appointment
            </button>
        </div>
    </form>
</div>

<script>
const API = {
    list: '../../api/appointments/index.php',
    create: '../../api/appointments/create.php',
    update: '../../api/appointments/update.php',
    remove: '../../api/appointments/remove.php'
};

let appointments = [];

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function showMessage(message, success = false) {
    const el = document.getElementById('appointmentMessage');
    el.textContent = message;
    el.style.color = success ? 'green' : '#b42318';
}

async function apiRequest(url, method = 'GET', data = null) {
    const options = {
        method,
        credentials: 'same-origin',
        headers: {'Content-Type': 'application/json'}
    };

    if (data) options.body = JSON.stringify(data);

    const response = await fetch(url, options);
    const result = await response.json();

    if (!response.ok || result.success === false) {
        throw new Error(result.message || result.error || 'Request failed.');
    }

    return result;
}

async function loadAppointments() {
    const tbody = document.getElementById('appointmentTableBody');
    tbody.innerHTML = '<tr><td colspan="8">Loading...</td></tr>';

    try {
        const result = await apiRequest(API.list);

        appointments = Array.isArray(result.data)
            ? result.data
            : (Array.isArray(result) ? result : []);

        renderAppointments();
        showMessage('');
    } catch (error) {
        tbody.innerHTML =
            '<tr><td colspan="8">Could not load appointments.</td></tr>';
        showMessage(error.message);
    }
}

function renderAppointments() {
    const search = document.getElementById('searchAppointments')
        .value.toLowerCase();

    const filtered = appointments.filter(a =>
        [
            a.appointment_id,
            a.patient_id,
            a.doctor_id,
            a.appointment_date,
            a.appointment_time,
            a.reason,
            a.status
        ].some(value => String(value ?? '').toLowerCase().includes(search))
    );

    document.getElementById('appointmentCount').textContent =
        appointments.length + ' registered appointments';

    const tbody = document.getElementById('appointmentTableBody');

    if (!filtered.length) {
        tbody.innerHTML =
            '<tr><td colspan="8" style="text-align:center">No appointments found.</td></tr>';
        return;
    }

    tbody.innerHTML = filtered.map(a => `
        <tr>
            <td>${escapeHTML(a.appointment_id)}</td>
            <td>${escapeHTML(a.patient_id)}</td>
            <td>${escapeHTML(a.doctor_id)}</td>
            <td>${escapeHTML(a.appointment_date)}</td>
            <td>${escapeHTML(a.appointment_time)}</td>
            <td>${escapeHTML(a.reason || '-')}</td>
            <td>
                <span class="appointment-status">
                    ${escapeHTML(a.status || 'Pending')}
                </span>
            </td>
            <td style="white-space:nowrap">
                <button class="appointment-edit"
                    onclick="editAppointment(${Number(a.appointment_id)})">
                    Edit
                </button>
                <button class="appointment-delete"
                    onclick="deleteAppointment(${Number(a.appointment_id)})">
                    Delete
                </button>
            </td>
        </tr>
    `).join('');
}

function openAddModal() {
    document.getElementById('appointmentForm').reset();
    document.getElementById('appointment_id').value = '';
    document.getElementById('modalTitle').textContent = 'Add Appointment';
    document.getElementById('appointmentFormMessage').textContent = '';
    document.getElementById('appointmentModal').classList.add('active');
}

function closeModal() {
    document.getElementById('appointmentModal').classList.remove('active');
}

function editAppointment(id) {
    const a = appointments.find(item =>
        Number(item.appointment_id) === Number(id)
    );

    if (!a) return;

    document.getElementById('appointment_id').value = a.appointment_id;
    document.getElementById('patient_id').value = a.patient_id;
    document.getElementById('doctor_id').value = a.doctor_id;
    document.getElementById('appointment_date').value =
        String(a.appointment_date).substring(0, 10);
    document.getElementById('appointment_time').value =
        String(a.appointment_time).substring(0, 5);
    document.getElementById('reason').value = a.reason || '';
    document.getElementById('status').value = a.status || 'Pending';

    document.getElementById('modalTitle').textContent = 'Edit Appointment';
    document.getElementById('appointmentFormMessage').textContent = '';
    document.getElementById('appointmentModal').classList.add('active');
}

document.getElementById('appointmentForm').addEventListener('submit',
    async function(event) {
        event.preventDefault();

        const id = document.getElementById('appointment_id').value;

        const data = {
            patient_id: Number(document.getElementById('patient_id').value),
            doctor_id: Number(document.getElementById('doctor_id').value),
            appointment_date: document.getElementById('appointment_date').value,
            appointment_time: document.getElementById('appointment_time').value,
            reason: document.getElementById('reason').value.trim(),
            status: document.getElementById('status').value
        };

        if (id) data.appointment_id = Number(id);

        const message = document.getElementById('appointmentFormMessage');
        const button = this.querySelector('button[type="submit"]');

        button.disabled = true;
        message.textContent = 'Saving...';

        try {
            await apiRequest(
                id ? API.update : API.create,
                id ? 'PUT' : 'POST',
                data
            );

            closeModal();
            showMessage(
                id ? 'Appointment updated successfully.' :
                     'Appointment created successfully.',
                true
            );

            await loadAppointments();
        } catch (error) {
            message.textContent = error.message;
            message.style.color = '#b42318';
        } finally {
            button.disabled = false;
        }
    }
);

async function deleteAppointment(id) {
    if (!confirm('Are you sure you want to delete this appointment?')) return;

    try {
        await apiRequest(API.remove, 'DELETE', {
            appointment_id: Number(id)
        });

        showMessage('Appointment deleted successfully.', true);
        await loadAppointments();
    } catch (error) {
        showMessage(error.message);
    }
}

document.getElementById('searchAppointments')
    .addEventListener('input', renderAppointments);

loadAppointments();
</script>

</body>
</html>


<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$adminName = htmlspecialchars(
    $_SESSION['full_name'] ?? 'Admin Hospital',
    ENT_QUOTES,
    'UTF-8'
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS | Admissions Management</title>
    <link rel="stylesheet" href="../../assets/css/style.css">

    <!-- <style> -->
      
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
            <a class="nav-link" href="appointments.php">▦ Appointments</a>
            <a class="nav-link" href="rooms.php">▣ Rooms</a>
            <a class="nav-link active" href="admissions.php">▤ Admissions</a>
            <a class="nav-link" href="payments.php">＄ Payments</a>
            <a class="nav-link" href="users.php">♙ Users</a>
        </nav>

        <a class="logout-link" href="../../api/auth/logout.php">↪ Logout</a>
    </aside>

    <main class="dashboard-main">

        <header class="dashboard-header">
            <div>
                <h1>Admissions Management</h1>
                <p>Manage patient admissions, rooms and discharge records.</p>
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
                    <h2>All Admissions</h2>
                    <span id="admissionCount">Loading admissions...</span>
                </div>

                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <button type="button" class="signin-button"
                        style="width:auto;margin:0;padding:12px 20px;background:#64748b"
                        onclick="loadAdmissions()">↻ Refresh</button>

                    <button type="button" class="signin-button"
                        style="width:auto;margin:0;padding:12px 20px"
                        onclick="openAddModal()">+ Add Admission</button>
                </div>
            </div>

            <div class="admission-toolbar">
                <input type="search" id="searchAdmissions"
                    placeholder="Search by patient ID, room ID, date or diagnosis...">
            </div>

            <p id="admissionMessage"></p>

            <div class="admission-table-wrapper">
                <table class="admission-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient ID</th>
                            <th>Room ID</th>
                            <th>Admission Date</th>
                            <th>Discharge Date</th>
                            <th>Diagnosis</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="admissionTableBody">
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

<div class="admission-modal" id="admissionModal">
    <form class="admission-form" id="admissionForm">
        <h2 id="modalTitle">Add Admission</h2>

        <input type="hidden" id="admission_id">

        <div class="admission-grid">
            <div>
                <label for="patient_id">Patient ID *</label>
                <input type="number" id="patient_id" min="1" required>
            </div>

            <div>
                <label for="room_id">Room ID *</label>
                <input type="number" id="room_id" min="1" required>
            </div>

            <div>
                <label for="admission_date">Admission Date *</label>
                <input type="date" id="admission_date" required>
            </div>

            <div>
                <label for="discharge_date">Discharge Date</label>
                <input type="date" id="discharge_date">
            </div>

            <div>
                <label for="status">Status</label>
                <select id="status">
                    <option value="Admitted">Admitted</option>
                    <option value="Discharged">Discharged</option>
                </select>
            </div>

            <div>
                <label for="diagnosis">Diagnosis</label>
                <textarea id="diagnosis" maxlength="255"
                    placeholder="Enter diagnosis"></textarea>
            </div>
        </div>

        <p id="admissionFormMessage"></p>

        <div class="admission-actions">
            <button type="button" class="admission-cancel"
                onclick="closeModal()">Cancel</button>
            <button type="submit" class="admission-save">Save Admission</button>
        </div>
    </form>
</div>

<script>
const API = {
    list: '../../api/admissions/index.php',
    create: '../../api/admissions/create.php',
    update: '../../api/admissions/update.php',
    remove: '../../api/admissions/remove.php'
};

let admissions = [];

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&':'&amp;', '<':'&lt;', '>':'&gt;',
        '"':'&quot;', "'":'&#039;'
    })[char]);
}

async function apiRequest(url, method='GET', data=null) {
    const options = {
        method,
        credentials:'same-origin',
        headers:{'Content-Type':'application/json'}
    };

    if (data) options.body = JSON.stringify(data);

    const response = await fetch(url, options);
    const result = await response.json();

    if (!response.ok || result.success === false) {
        throw new Error(result.message || result.error || 'Request failed.');
    }

    return result;
}

function showMessage(message, success=false) {
    const el = document.getElementById('admissionMessage');
    el.textContent = message;
    el.style.color = success ? 'green' : '#b42318';
}

async function loadAdmissions() {
    const tbody = document.getElementById('admissionTableBody');
    tbody.innerHTML = '<tr><td colspan="8">Loading...</td></tr>';

    try {
        const result = await apiRequest(API.list);
        admissions = Array.isArray(result.data) ? result.data : [];
        renderAdmissions();
        showMessage('');
    } catch(error) {
        tbody.innerHTML =
            '<tr><td colspan="8">Could not load admissions.</td></tr>';
        showMessage(error.message);
    }
}

function renderAdmissions() {
    const search = document.getElementById('searchAdmissions')
        .value.toLowerCase();

    const filtered = admissions.filter(a =>
        [
            a.admission_id, a.patient_id, a.room_id,
            a.admission_date, a.discharge_date,
            a.diagnosis, a.status
        ].some(v => String(v ?? '').toLowerCase().includes(search))
    );

    document.getElementById('admissionCount').textContent =
        admissions.length + ' registered admissions';

    const tbody = document.getElementById('admissionTableBody');

    if (!filtered.length) {
        tbody.innerHTML =
            '<tr><td colspan="8" style="text-align:center">No admissions found.</td></tr>';
        return;
    }

    tbody.innerHTML = filtered.map(a => `
        <tr>
            <td>${escapeHTML(a.admission_id)}</td>
            <td>${escapeHTML(a.patient_id)}</td>
            <td>${escapeHTML(a.room_id)}</td>
            <td>${escapeHTML(a.admission_date)}</td>
            <td>${escapeHTML(a.discharge_date || '-')}</td>
            <td>${escapeHTML(a.diagnosis || '-')}</td>
            <td><span class="admission-status">${escapeHTML(a.status || 'Admitted')}</span></td>
            <td style="white-space:nowrap">
                <button class="admission-edit"
                    onclick="editAdmission(${Number(a.admission_id)})">Edit</button>
                <button class="admission-delete"
                    onclick="deleteAdmission(${Number(a.admission_id)})">Delete</button>
            </td>
        </tr>
    `).join('');
}

function openAddModal() {
    document.getElementById('admissionForm').reset();
    document.getElementById('admission_id').value = '';
    document.getElementById('modalTitle').textContent = 'Add Admission';
    document.getElementById('admissionFormMessage').textContent = '';
    document.getElementById('admissionModal').classList.add('active');
}

function closeModal() {
    document.getElementById('admissionModal').classList.remove('active');
}

function editAdmission(id) {
    const a = admissions.find(item =>
        Number(item.admission_id) === Number(id)
    );

    if (!a) return;

    document.getElementById('admission_id').value = a.admission_id;
    document.getElementById('patient_id').value = a.patient_id;
    document.getElementById('room_id').value = a.room_id;
    document.getElementById('admission_date').value =
        String(a.admission_date).substring(0,10);
    document.getElementById('discharge_date').value =
        a.discharge_date ? String(a.discharge_date).substring(0,10) : '';
    document.getElementById('diagnosis').value = a.diagnosis || '';
    document.getElementById('status').value = a.status || 'Admitted';

    document.getElementById('modalTitle').textContent = 'Edit Admission';
    document.getElementById('admissionFormMessage').textContent = '';
    document.getElementById('admissionModal').classList.add('active');
}

document.getElementById('admissionForm').addEventListener('submit',
    async function(event) {
        event.preventDefault();

        const id = document.getElementById('admission_id').value;

        const data = {
            patient_id:Number(document.getElementById('patient_id').value),
            room_id:Number(document.getElementById('room_id').value),
            admission_date:document.getElementById('admission_date').value,
            discharge_date:document.getElementById('discharge_date').value || null,
            diagnosis:document.getElementById('diagnosis').value.trim(),
            status:document.getElementById('status').value
        };

        if (id) data.admission_id = Number(id);

        const message = document.getElementById('admissionFormMessage');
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
            await loadAdmissions();
            showMessage(
                id ? 'Admission updated successfully.' :
                     'Admission created successfully.',
                true
            );
        } catch(error) {
            message.textContent = error.message;
            message.style.color = '#b42318';
        } finally {
            button.disabled = false;
        }
    }
);

async function deleteAdmission(id) {
    if (!confirm('Are you sure you want to delete this admission?')) return;

    try {
        await apiRequest(API.remove, 'DELETE', {
            admission_id:Number(id)
        });

        await loadAdmissions();
        showMessage('Admission deleted successfully.', true);
    } catch(error) {
        showMessage(error.message);
    }
}

document.getElementById('searchAdmissions')
    .addEventListener('input', renderAdmissions);

loadAdmissions();
</script>

</body>
</html>

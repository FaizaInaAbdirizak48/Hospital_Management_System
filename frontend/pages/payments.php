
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
<title>HMS | Payments</title>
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
        <a class="nav-link" href="appointments.php">▦ Appointments</a>
        <a class="nav-link" href="rooms.php">▣ Rooms</a>
        <a class="nav-link" href="admissions.php">▤ Admissions</a>
        <a class="nav-link active" href="payments.php">＄ Payments</a>
        <a class="nav-link" href="users.php">♙ Users</a>
    </nav>

    <a class="logout-link" href="../../api/auth/logout.php">↪ Logout</a>
</aside>

<main class="dashboard-main">

<header class="dashboard-header">
    <div>
        <h1>Payments Management</h1>
        <p>Manage patient payments and payment records.</p>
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
            <h2>All Payments</h2>
            <span id="paymentCount">Loading payments...</span>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <button type="button" class="signin-button"
                style="width:auto;margin:0;padding:12px 20px;background:#64748b"
                onclick="loadPayments()">↻ Refresh</button>

            <button type="button" class="signin-button"
                style="width:auto;margin:0;padding:12px 20px"
                onclick="openAddModal()">+ Add Payment</button>
        </div>
    </div>

    <div class="payment-toolbar">
        <input type="search" id="searchPayments"
            placeholder="Search by patient ID, payment method or status...">
    </div>

    <p id="paymentMessage"></p>

    <div class="payment-table-wrapper">
        <table class="payment-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient ID</th>
                    <th>Amount</th>
                    <th>Payment Date</th>
                    <th>Method</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="paymentTableBody">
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

<div class="payment-modal" id="paymentModal">
<form class="payment-form" id="paymentForm">
    <h2 id="modalTitle">Add Payment</h2>
    <input type="hidden" id="payment_id">

    <div class="payment-grid">
        <div>
            <label for="patient_id">Patient ID *</label>
            <input type="number" id="patient_id" min="1" required>
        </div>

        <div>
            <label for="amount">Amount *</label>
            <input type="number" id="amount" min="0.01"
                step="0.01" required>
        </div>

        <div>
            <label for="payment_date">Payment Date</label>
            <input type="datetime-local" id="payment_date">
        </div>

        <div>
            <label for="payment_method">Payment Method</label>
            <select id="payment_method">
                <option value="">Select method</option>
                <option value="Cash">Cash</option>
                <option value="Card">Card</option>
                <option value="Mobile Money">Mobile Money</option>
            </select>
        </div>

        <div>
            <label for="status">Status</label>
            <select id="status">
                <option value="Paid">Paid</option>
                <option value="Pending">Pending</option>
                <option value="Cancelled">Cancelled</option>
            </select>
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" maxlength="255"
                placeholder="Payment details"></textarea>
        </div>
    </div>

    <p id="paymentFormMessage"></p>

    <div class="payment-actions">
        <button type="button" class="payment-cancel"
            onclick="closeModal()">Cancel</button>
        <button type="submit" class="payment-save">Save Payment</button>
    </div>
</form>
</div>

<script>
const API = {
    list: '../../api/payments/index.php',
    create: '../../api/payments/create.php',
    update: '../../api/payments/update.php',
    remove: '../../api/payments/remove.php'
};

let payments = [];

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
    const el = document.getElementById('paymentMessage');
    el.textContent = message;
    el.style.color = success ? 'green' : '#b42318';
}

async function loadPayments() {
    const tbody = document.getElementById('paymentTableBody');
    tbody.innerHTML = '<tr><td colspan="8">Loading...</td></tr>';

    try {
        const result = await apiRequest(API.list);
        payments = Array.isArray(result.data) ? result.data : [];
        renderPayments();
        showMessage('');
    } catch(error) {
        tbody.innerHTML =
            '<tr><td colspan="8">Could not load payments.</td></tr>';
        showMessage(error.message);
    }
}

function renderPayments() {
    const search = document.getElementById('searchPayments')
        .value.toLowerCase();

    const filtered = payments.filter(p =>
        [
            p.payment_id, p.patient_id, p.amount,
            p.payment_date, p.payment_method,
            p.description, p.status
        ].some(v => String(v ?? '').toLowerCase().includes(search))
    );

    document.getElementById('paymentCount').textContent =
        payments.length + ' registered payments';

    const tbody = document.getElementById('paymentTableBody');

    if (!filtered.length) {
        tbody.innerHTML =
            '<tr><td colspan="8" style="text-align:center">No payments found.</td></tr>';
        return;
    }

    tbody.innerHTML = filtered.map(p => `
        <tr>
            <td>${escapeHTML(p.payment_id)}</td>
            <td>${escapeHTML(p.patient_id)}</td>
            <td>${escapeHTML(p.amount)}</td>
            <td>${escapeHTML(p.payment_date)}</td>
            <td>${escapeHTML(p.payment_method || '-')}</td>
            <td>${escapeHTML(p.description || '-')}</td>
            <td><span class="payment-status">${escapeHTML(p.status || 'Pending')}</span></td>
            <td style="white-space:nowrap">
                <button class="payment-edit"
                    onclick="editPayment(${Number(p.payment_id)})">Edit</button>
                <button class="payment-delete"
                    onclick="deletePayment(${Number(p.payment_id)})">Delete</button>
            </td>
        </tr>
    `).join('');
}

function openAddModal() {
    document.getElementById('paymentForm').reset();
    document.getElementById('payment_id').value = '';
    document.getElementById('modalTitle').textContent = 'Add Payment';
    document.getElementById('paymentFormMessage').textContent = '';
    document.getElementById('paymentModal').classList.add('active');
}

function closeModal() {
    document.getElementById('paymentModal').classList.remove('active');
}

function editPayment(id) {
    const p = payments.find(item =>
        Number(item.payment_id) === Number(id)
    );

    if (!p) return;

    document.getElementById('payment_id').value = p.payment_id;
    document.getElementById('patient_id').value = p.patient_id;
    document.getElementById('amount').value = p.amount;
    document.getElementById('payment_method').value = p.payment_method || '';
    document.getElementById('description').value = p.description || '';
    document.getElementById('status').value = p.status || 'Pending';

    if (p.payment_date) {
        const date = new Date(String(p.payment_date).replace(' ', 'T'));
        if (!isNaN(date.getTime())) {
            document.getElementById('payment_date').value =
                new Date(date.getTime() - date.getTimezoneOffset() * 60000)
                .toISOString().slice(0,16);
        }
    } else {
        document.getElementById('payment_date').value = '';
    }

    document.getElementById('modalTitle').textContent = 'Edit Payment';
    document.getElementById('paymentFormMessage').textContent = '';
    document.getElementById('paymentModal').classList.add('active');
}

document.getElementById('paymentForm').addEventListener('submit',
async function(event) {
    event.preventDefault();

    const id = document.getElementById('payment_id').value;

    const data = {
        patient_id:Number(document.getElementById('patient_id').value),
        amount:Number(document.getElementById('amount').value),
        payment_date:document.getElementById('payment_date').value || null,
        payment_method:document.getElementById('payment_method').value || null,
        description:document.getElementById('description').value.trim(),
        status:document.getElementById('status').value
    };

    if (id) data.payment_id = Number(id);

    const message = document.getElementById('paymentFormMessage');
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
        await loadPayments();
        showMessage(
            id ? 'Payment updated successfully.' :
                 'Payment created successfully.',
            true
        );
    } catch(error) {
        message.textContent = error.message;
        message.style.color = '#b42318';
    } finally {
        button.disabled = false;
    }
});

async function deletePayment(id) {
    if (!confirm('Are you sure you want to delete this payment?')) return;

    try {
        await apiRequest(API.remove, 'DELETE', {
            payment_id:Number(id)
        });

        await loadPayments();
        showMessage('Payment deleted successfully.', true);
    } catch(error) {
        showMessage(error.message);
    }
}

document.getElementById('searchPayments')
    .addEventListener('input', renderPayments);

loadPayments();
</script>

</body>
</html>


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
    <title>HMS | Rooms</title>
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
            <a class="nav-link active" href="rooms.php">▣ Rooms</a>
            <a class="nav-link" href="admissions.php">▤ Admissions</a>
            <a class="nav-link" href="payments.php">＄ Payments</a>
            <a class="nav-link" href="users.php">♙ Users</a>
        </nav>

        <a class="logout-link" href="../../api/auth/logout.php">↪ Logout</a>
    </aside>

    <main class="dashboard-main">

        <header class="dashboard-header">
            <div>
                <h1>Rooms Management</h1>
                <p>Manage hospital rooms, availability and prices.</p>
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

            <div class="room-panel-actions">
                
                <div>
                    <h2>All Rooms</h2>
                    <span id="roomCount">Loading rooms...</span>
                </div>

                <div class="room-button-group">
                    <button class="signin-button room-refresh-button"
                        type="button" onclick="loadRooms()">
                        ↻ Refresh
                    </button>

                    <button class="signin-button"
                        type="button" onclick="openRoomModal()">
                        + Add Room
                    </button>
                </div>
            </div>

            <div class="room-toolbar">
                <input type="search" id="roomSearch"
                    placeholder="Search room number or room type...">

                <select id="roomStatusFilter">
                    <option value="">All Statuses</option>
                    <option value="Available">Available</option>
                    <option value="Occupied">Occupied</option>
                    <option value="Maintenance">Maintenance</option>
                </select>
            </div>

            <p id="roomMessage" class="room-message"></p>

            <div class="room-table-wrapper">
                <table class="room-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Room Number</th>
                            <th>Room Type</th>
                            <th>Price Per Day</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="roomTableBody">
                        <tr>
                            <td colspan="6" class="room-empty">Loading rooms...</td>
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

<div id="roomModal" class="room-modal">
    <form id="roomForm" class="room-form">
        <h2 id="roomModalTitle">Add Room</h2>

        <input type="hidden" id="room_id">

      <div class="room-form-grid">

    <div>
        <label for="room_number">Room Number *</label>
        <input type="text" id="room_number" maxlength="20" required>
    </div>

    <div>
        <label for="room_type">Room Type *</label>
        <input type="text" id="room_type" maxlength="50" required>
    </div>

    <div>
        <label for="price_per_day">Price Per Day *</label>
        <input type="number" id="price_per_day"
               min="0" step="0.01" required>
    </div>

    <div>
        <label for="room_status">Status</label>
        <select id="room_status">
            <option value="Available">Available</option>
            <option value="Occupied">Occupied</option>
            <option value="Maintenance">Maintenance</option>
        </select>
    </div>

</div>
            <option value="Available">Available</option>
            <option value="Occupied">Occupied</option>
            <option value="Maintenance">Maintenance</option>
        </select>

        <p id="roomFormMessage"></p>

        <div class="room-form-actions">
            <button type="button" class="room-cancel"
                onclick="closeRoomModal()">Cancel</button>
            <button type="submit" class="room-save">Save Room</button>
        </div>
    </form>
</div>

<script>
const ROOM_API = {
    list: '../../api/rooms/index.php',
    create: '../../api/rooms/create.php',
    update: '../../api/rooms/update.php',
    remove: '../../api/rooms/remove.php'
};

let rooms = [];

async function roomRequest(url, method = 'GET', data = null) {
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

function roomEscape(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

async function loadRooms() {
    const tbody = document.getElementById('roomTableBody');
    tbody.innerHTML = '<tr><td colspan="6">Loading...</td></tr>';

    try {
        const result = await roomRequest(ROOM_API.list);
        rooms = Array.isArray(result.data) ? result.data : [];
        renderRooms();
        showRoomMessage('');
    } catch (error) {
        tbody.innerHTML = '<tr><td colspan="6">Unable to load rooms.</td></tr>';
        showRoomMessage(error.message);
    }
}

function renderRooms() {
    const search = document.getElementById('roomSearch').value.toLowerCase();
    const status = document.getElementById('roomStatusFilter').value;

    const filtered = rooms.filter(room => {
        const matchesSearch =
            String(room.room_number).toLowerCase().includes(search) ||
            String(room.room_type).toLowerCase().includes(search);

        return matchesSearch && (!status || room.status === status);
    });

    document.getElementById('roomCount').textContent =
        rooms.length + ' registered rooms';

    const tbody = document.getElementById('roomTableBody');

    if (!filtered.length) {
        tbody.innerHTML =
            '<tr><td colspan="6" class="room-empty">No rooms found.</td></tr>';
        return;
    }

    tbody.innerHTML = filtered.map(room => `
         <tr>
        <td>${roomEscape(room.room_id)}</td>
        <td>${roomEscape(room.room_number)}</td>
        <td>${roomEscape(room.room_type)}</td>
        <td>${Number(room.price_per_day).toFixed(2)}</td>
        <td><span class="room-status">${roomEscape(room.status || 'Available')}</span></td>
        <td class="room-action-cell">
            <button class="room-edit-btn" type="button"
                onclick="editRoom(${Number(room.room_id)})">Edit</button>
            <button class="room-delete-btn" type="button"
                onclick="deleteRoom(${Number(room.room_id)})">Delete</button>
        </td>
    </tr>
    `).join('');
}

function showRoomMessage(message, success = false) {
    const el = document.getElementById('roomMessage');
    el.textContent = message;
    el.style.color = success ? 'green' : '#b42318';
}

function openRoomModal() {
    document.getElementById('roomForm').reset();
    document.getElementById('room_id').value = '';
    document.getElementById('roomModalTitle').textContent = 'Add Room';
    document.getElementById('roomFormMessage').textContent = '';
    document.getElementById('roomModal').classList.add('active');
}

function closeRoomModal() {
    document.getElementById('roomModal').classList.remove('active');
}

function editRoom(id) {
    const room = rooms.find(r => Number(r.room_id) === Number(id));
    if (!room) return;

    document.getElementById('room_id').value = room.room_id;
    document.getElementById('room_number').value = room.room_number;
    document.getElementById('room_type').value = room.room_type;
    document.getElementById('price_per_day').value = room.price_per_day;
    document.getElementById('room_status').value = room.status || 'Available';

    document.getElementById('roomModalTitle').textContent = 'Edit Room';
    document.getElementById('roomFormMessage').textContent = '';
    document.getElementById('roomModal').classList.add('active');
}

document.getElementById('roomForm').addEventListener('submit', async function(event) {
    event.preventDefault();

    const id = document.getElementById('room_id').value;

    const data = {
        room_number: document.getElementById('room_number').value.trim(),
        room_type: document.getElementById('room_type').value.trim(),
        price_per_day: Number(document.getElementById('price_per_day').value),
        status: document.getElementById('room_status').value
    };

    if (id) data.room_id = Number(id);

    const message = document.getElementById('roomFormMessage');
    const button = this.querySelector('button[type="submit"]');

    button.disabled = true;
    message.textContent = 'Saving...';

    try {
        await roomRequest(
            id ? ROOM_API.update : ROOM_API.create,
            id ? 'PUT' : 'POST',
            data
        );

        closeRoomModal();
        await loadRooms();
        showRoomMessage(id ? 'Room updated successfully.' : 'Room added successfully.', true);
    } catch (error) {
        message.textContent = error.message;
        message.style.color = '#b42318';
    } finally {
        button.disabled = false;
    }
});

async function deleteRoom(id) {
    const room = rooms.find(r => Number(r.room_id) === Number(id));
    if (!room) return;

    if (!confirm('Delete room ' + room.room_number + '?')) return;

    try {
        await roomRequest(ROOM_API.remove, 'DELETE', {
            room_id: Number(id)
        });

        await loadRooms();
        showRoomMessage('Room deleted successfully.', true);
    } catch (error) {
        showRoomMessage(error.message);
    }
}

document.getElementById('roomSearch').addEventListener('input', renderRooms);
document.getElementById('roomStatusFilter').addEventListener('change', renderRooms);

loadRooms();
</script>

</body>
</html>

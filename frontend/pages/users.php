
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
    <title>HMS | Users Management</title>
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
            <a class="nav-link" href="payments.php">＄ Payments</a>
            <a class="nav-link active" href="users.php">♙ Users</a>
        </nav>

        <a class="logout-link" href="../../api/auth/logout.php">↪ Logout</a>
    </aside>

    <main class="dashboard-main">

        <header class="dashboard-header">
            <div>
                <h1>Users Management</h1>
                <p>Manage hospital staff accounts and user permissions.</p>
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
                    <h2>All Users</h2>
                    <span id="userCount">Users management</span>
                </div>

                <div class="user-toolbar-actions">
                    <button type="button" class="user-refresh"
                        onclick="loadUsers()">↻ Refresh</button>

                    <button type="button" class="user-add"
                        onclick="openUserModal()">+ Add User</button>
                </div>
            </div>

            <div class="user-toolbar">
                <input type="search" id="userSearch"
                    placeholder="Search by name, username, email or phone...">

                <select id="userStatusFilter">
                    <option value="">All Statuses</option>
                    <option value="Active">Active</option>
                    <option value="Not Active">Not Active</option>
                </select>
            </div>

            <p id="userMessage"></p>

            <div class="user-table-wrapper">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="userTableBody">
                        <tr>
                            <td colspan="8">Loading users...</td>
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

<!-- Add / Edit User Modal -->
<div class="user-modal" id="userModal">
    <form class="user-form" id="userForm">

        <h2 id="userModalTitle">Add User</h2>

        <input type="hidden" id="user_id">

        <div class="user-form-grid">

            <div>
                <label for="first_name">First Name *</label>
                <input type="text" id="first_name" maxlength="50" required>
            </div>

            <div>
                <label for="last_name">Last Name *</label>
                <input type="text" id="last_name" maxlength="50" required>
            </div>

            <div>
                <label for="sex">Sex *</label>
                <select id="sex" required>
                    <option value="">Select sex</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <div>
                <label for="username">Username *</label>
                <input type="text" id="username" maxlength="50" required>
            </div>

            <div>
                <label for="email">Email *</label>
                <input type="email" id="email" maxlength="100" required>
            </div>

            <div>
                <label for="phone">Phone</label>
                <input type="text" id="phone" maxlength="20">
            </div>

            <div>
                <label for="password">Password</label>
                <input type="password" id="password"
                    minlength="8" autocomplete="new-password">
            </div>

            <div>
                <label for="user_type">User Role *</label>
                <select id="user_type" required>
                    <option value="Receptionist">Receptionist</option>
                    <option value="Admin">Admin</option>
                    <option value="Doctor">Doctor</option>
                    <option value="Nurse">Nurse</option>
                </select>
            </div>

            <div>
                <label for="user_status">Status</label>
                <select id="user_status">
                    <option value="Active">Active</option>
                    <option value="Not Active">Not Active</option>
                </select>
            </div>

        </div>

        <p id="userFormMessage"></p>

        <div class="user-form-actions">
            <button type="button" class="user-cancel"
                onclick="closeUserModal()">Cancel</button>

            <button type="submit" class="user-save">Save User</button>
        </div>

    </form>
</div>

<script src="../../assets/js/users.js"></script>
</body>
</html>

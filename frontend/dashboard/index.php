
<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// Check 5-minute inactivity timeout
$timeout = 300;

if (
    isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity']) > $timeout
) {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();

    header("Location: ../index.php?expired=1");
    exit;
}

// Update last activity time
$_SESSION['last_activity'] = time();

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
    <title>HMS | Admin Dashboard</title>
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
            <a class="nav-link active" href="index.php">▦ Dashboard</a>
            <a class="nav-link" href="../pages/patients.php">♙ Patients</a>
            <a class="nav-link" href="../pages/doctors.php">⚕ Doctors</a>
            <a class="nav-link" href="../pages/departments.php">▤ Departments</a>
            <a class="nav-link" href="../pages/appointments.php">▦ Appointments</a>
            <a class="nav-link" href="../pages/rooms.php">▣ Rooms</a>
            <a class="nav-link" href="../pages/admissions.php">▤ Admissions</a>
            <a class="nav-link" href="../pages/payments.php">＄ Payments</a>
            <a class="nav-link" href="../pages/users.php">♙ Users</a>
        </nav>

        <a class="logout-link" href="../../api/auth/logout.php">↪ Logout</a>
    </aside>

    <main class="dashboard-main">

        <header class="dashboard-header">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome to your hospital management system.</p>
            </div>

            <div class="profile">
                <div class="profile-avatar">A</div>
                <div>
                    <strong><?= $adminName ?></strong>
                    <small>Administrator</small>
                </div>
            </div>
        </header>

        <section class="welcome-banner">
            <div>
                <h2>Welcome back, <?= $adminName ?> 👋</h2>
                <p>Here's what's happening in your hospital today.</p>
            </div>
            <span class="welcome-icon">✚</span>
        </section>

        <section class="dashboard-stats">
            <article class="dashboard-card">
                <div class="stat-icon blue">♙</div>
                <p>Total Patients</p>
                <h2 id="patientsCount">—</h2>
                <small>Registered patients</small>
            </article>

            <article class="dashboard-card">
                <div class="stat-icon green">⚕</div>
                <p>Total Doctors</p>
                <h2 id="doctorsCount">—</h2>
                <small>Registered doctors</small>
            </article>

            <article class="dashboard-card">
                <div class="stat-icon orange">▦</div>
                <p>Appointments</p>
                <h2 id="appointmentsCount">—</h2>
                <small>Appointment records</small>
            </article>

            <article class="dashboard-card">
                <div class="stat-icon purple">▣</div>
                <p>Total Rooms</p>
                <h2 id="roomsCount">—</h2>
                <small>Hospital rooms</small>
            </article>
        </section>

        <section class="dashboard-bottom">
            <div class="dashboard-panel">
                <div class="panel-heading">
                    <h3>Hospital Modules</h3>
                    <span>Quick access</span>
                </div>

                <div class="quick-links">
                    <a href="../pages/patients.php">Patients <span>→</span></a>
                    <a href="../pages/doctors.php">Doctors <span>→</span></a>
                    <a href="../pages/appointments.php">Appointments <span>→</span></a>
                    <a href="../pages/payments.php">Payments <span>→</span></a>
                </div>
            </div>

            <div class="dashboard-panel system-panel">
                <div class="panel-heading">
                    <h3>System Overview</h3>
                </div>
                <div class="system-status">
                    <span class="status-dot"></span>
                    Backend API
                    <strong>Connected</strong>
                </div>
                <div class="system-status">
                    <span class="status-dot"></span>
                    Admin Session
                    <strong>Active</strong>
                </div>
                <p class="system-note">
                    Hospital Management System
                    <br>Secure administration portal
                </p>
            </div>
        </section>

        <footer class="dashboard-footer">
            Hospital Management System © 2026
        </footer>

    </main>
</div>

<script src="../../assets/js/dashboard.js"></script>
</body>
</html>

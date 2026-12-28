
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">
    <div class="sidebar-brand">
        <span class="sidebar-logo">✚</span>
        <h2>HMS <small>Hospital System</small></h2>
    </div>

    <p class="menu-label">MAIN MENU</p>

    <nav class="sidebar-nav">
        <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>"
           href="../dashboard/index.php">▦ Dashboard</a>

        <a class="nav-link <?= $currentPage === 'patients.php' ? 'active' : '' ?>"
           href="../pages/patients.php">♙ Patients</a>

        <a class="nav-link <?= $currentPage === 'doctors.php' ? 'active' : '' ?>"
           href="../pages/doctors.php">⚕ Doctors</a>

        <a class="nav-link <?= $currentPage === 'departments.php' ? 'active' : '' ?>"
           href="../pages/departments.php">▤ Departments</a>

        <a class="nav-link <?= $currentPage === 'appointments.php' ? 'active' : '' ?>"
           href="../pages/appointments.php">▦ Appointments</a>

        <a class="nav-link <?= $currentPage === 'rooms.php' ? 'active' : '' ?>"
           href="../pages/rooms.php">▣ Rooms</a>

        <a class="nav-link <?= $currentPage === 'admissions.php' ? 'active' : '' ?>"
           href="../pages/admissions.php">▤ Admissions</a>

        <a class="nav-link <?= $currentPage === 'payments.php' ? 'active' : '' ?>"
           href="../pages/payments.php">＄ Payments</a>

        <a class="nav-link <?= $currentPage === 'users.php' ? 'active' : '' ?>"
           href="../pages/users.php">♙ Users</a>
    </nav>

    <div class="sidebar-footer">
        <a href="../../api/auth/logout.php">↪ Logout</a>
    </div>
</aside>

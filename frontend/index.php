
<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS | Sign In</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">

<div class="login-layout">
    <section class="brand-panel">
        <div class="brand-logo">✚</div>
        <h2>Hospital Management System</h2>

        <div class="brand-content">
            <h1>Healthcare<br>Management<br>Made Simple.</h1>
            <p>One platform to manage patients, doctors,
               appointments, rooms, admissions and payments.</p>

            <div class="feature-list">
                <span>♙ Patients</span>
                <span>⚕ Doctors</span>
                <span>▦ Appointments</span>
            </div>
        </div>

        <p class="brand-footer">Secure • Reliable • Efficient</p>
    </section>

    <section class="form-panel">
        <form class="login-card" id="loginForm">
            <div class="form-logo">✚</div>
            <h1>Welcome Back</h1>
            <p class="subtitle">Sign in to your account</p>

            <div id="loginMessage" class="login-message"></div>

            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   placeholder="Enter your username" required>

            <label for="password">Password</label>
            <div class="password-box">
                <input type="password" id="password" name="password"
                       placeholder="Enter your password" required>
                <button type="button" id="togglePassword">Show</button>
            </div>

           <div class="login-options">
    <label class="remember-option">
        <input type="checkbox" id="rememberMe" name="remember_me">
                Remember Me
            </label>

            <a href="forgot_password.php">Forgot Password?</a>
        </div>

        <button type="submit" class="signin-button" id="signinButton">
            Sign In →
        </button>

        <div class="signup-link">
            Don't have an account?
    <a href="register.php">Sign Up</a>
</div>

            <div class="heartbeat">────── ♥ ──────</div>
            <small>Hospital Management System © 2026</small>
        </form>
    </section>
</div>

<script src="../assets/js/login.js"></script>
</body>
</html>

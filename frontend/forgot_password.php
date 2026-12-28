
<?php
session_start();

// If already logged in, return to dashboard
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
    <title>HMS | Forgot Password</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">

<div class="login-layout">

    <section class="brand-panel">
        <div class="brand-logo">✚</div>
        <h2>Hospital Management System</h2>

        <div class="brand-content">
            <h1>Account<br>Recovery.</h1>
            <p>Keep your hospital account safe and secure.</p>
        </div>

        <p class="brand-footer">Secure • Reliable • Efficient</p>
    </section>

    <section class="form-panel">
        <div class="login-card">

            <div class="form-logo">✚</div>

            <h1>Forgot Password?</h1>

            <p class="subtitle">
                Need help accessing your account?
            </p>

            <div class="login-message">
                For security reasons, password resets are handled
                by the hospital administrator.

                <br><br>

                Please contact your HMS administrator and request
                a password reset.
            </div>

            <a href="index.php"
               class="signin-button"
               style="display:block; text-align:center; text-decoration:none;">
                Back to Sign In →
            </a>

            <div class="heartbeat">────── ♥ ──────</div>

            <small>Hospital Management System © 2026</small>

        </div>
    </section>

</div>

</body>
</html>

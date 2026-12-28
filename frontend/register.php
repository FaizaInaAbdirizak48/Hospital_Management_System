
<?php
session_start();

// Only logged-in Admin users can access registration
if (
    isset($_SESSION['user_id']) &&
    ($_SESSION['user_type'] ?? '') === 'Admin'
) {
    header("Location: dashboard/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HMS | Account Registration</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-page">

<div class="login-layout">

    <section class="brand-panel">
        <div class="brand-logo">✚</div>
        <h2>Hospital Management System</h2>

        <div class="brand-content">
            <h1>Secure Account<br>Registration.</h1>
            <p>Hospital accounts are created and managed by authorized administrators.</p>
        </div>

        <p class="brand-footer">Secure • Reliable • Efficient</p>
    </section>

    <section class="form-panel">
        <div class="login-card">

            <div class="form-logo">✚</div>

            <h1>Request an Account</h1>

            <p class="subtitle">
                New accounts are created by the hospital administrator.
            </p>

            <div class="login-message">
                Please contact your HMS administrator to request an account.
                The administrator will create your username, password and role.
            </div>

            <a href="index.php" class="signin-button"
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

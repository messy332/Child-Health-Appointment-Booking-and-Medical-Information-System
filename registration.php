<?php
session_start();

// Check if user is already logged in using role-specific session variables
if (isset($_SESSION['doctor_username']) || isset($_SESSION['session_user']) || isset($_SESSION['username'])) {

    // Redirect based on which session variable is set
    if (isset($_SESSION['doctor_username'])) {
        header('Location: doctor_dashboard.php');
        exit();
    } elseif (isset($_SESSION['session_user'])) {
        header('Location: admin.php');
        exit();
    } elseif (isset($_SESSION['username'])) {
        header('Location: patient_dashboard.php');
        exit();
    }
}

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
header("Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        // Prevent back button
        window.history.forward();

        function noBack() {
            window.history.forward();
        }

        // Check session on page load
        window.onload = function() {
            <?php if (isset($_SESSION['session_user']) || isset($_SESSION['doctor_username']) || isset($_SESSION['username'])): ?>
                window.location.href = '<?php
                                        if (isset($_SESSION['session_user'])) echo "admin.php";
                                        elseif (isset($_SESSION['doctor_username'])) echo "doctor_dashboard.php";
                                        else echo "patient_dashboard.php";
                                        ?>';
            <?php endif; ?>
        }
    </script>
    <link rel="stylesheet" href="../clinic_system/css/dashboard.css">
    <link rel="icon" type="image/png" href="image/logo.png">
    <title>verify_me.com</title>
</head>

<body onload="noBack();" onpageshow="if (event.persisted) noBack();" onunload="">
    <div class="container-div">
        <img src="image/reg.png" alt="reg.png" class="body">
    </div>

    <div>
        <button class="container-div1 div2"><a href="registration_form.php" class="link">PATIENT</a></button>
        <button class="container-div1 div3"><a href="doctor_registration.php" class="link">DOCTOR</a></button>
        <button class="container-div1 div3" style="position: absolute;margin: -400px 0px 0px 100px"><a href="admin_log.php" class="link">ADMIN</a></button>

    </div>
</body>

</html>
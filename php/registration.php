<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../clinic_system/css/dashboard.css">
    <link rel="icon" type="image/png" href="image/logo.png">
    <title>verify_me.com</title>
</head>

<body>
    <div class="container-div">
        <img src="image/reg.png" alt="reg.png" class="body" >
    </div>

    <div>
        <button class="container-div1 div2"><a href="registration_form.php" class="link">PATIENT</a></button>
        <button class="container-div1 div3"><a href="doctor_registration.php" class="link">DOCTOR</a></button>
        <button class="container-div1 div3" style="position: absolute;margin: -400px 0px 0px 100px"><a href="admin_log.php" class="link">ADMIN</a></button>

    </div>

</body>

</html>
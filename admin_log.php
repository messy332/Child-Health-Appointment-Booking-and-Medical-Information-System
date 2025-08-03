<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="image/logo.png">
    <link rel="stylesheet" href="../clinic_system/css/main.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&family=Roboto&family=Noto+Sans+JP&display=swap" rel="stylesheet">
    <title>admin/login</title>
</head>

<body>
    <img src="image/signin.png" alt="signin.png" class="image">
    <div class="form-container">
        <form action="" method="POST" class="form">
            <img src="image/logo.png" alt="logo.png" class="logo">
            <div class="header">
                <p>Sign in to CHABS</p>
            </div>

            <div>
                <label for="user" class="user">UserName</label><br>
                <input type="text" name="user" required class="u_name">
                <br><br>
            </div>

            <div>
                <label for="pass" class="pas">Password </label><br>
                <input type="password" name="pass" required class="pass">
                <br><br>
            </div>

            <input type="submit" name="login_me" value="Login" class="log"><br><br>
        </form>

        <br><br>
    </div>

    <div class="container-div">
        <a href="dashboard.php#terms" class="condition">Terms | </a>
        <a href="dashboard.php#terms" class="condition">Privacy | </a>
        <a href="dashboard.php#reviews" class="condition">Contact Chabs</a>
    </div>

</body>

</html>

<?php

if (isset($_POST['login_me'])) {
    $user = 'admin';
    $pass = '123';

    $u_name = $_POST['user'];
    $p_pass = $_POST['pass'];

    if ($u_name === $user && $p_pass === $pass) {
        if (isset($_SESSION['session_user'])) {
            header('Location: admin.php');
            exit();
        }
        $_SESSION['session_user'] = $user;
        header('location:admin.php'); // Redirect to dashboard after login
    } else {
        echo 'Invalid username and password';
    }
}
?>
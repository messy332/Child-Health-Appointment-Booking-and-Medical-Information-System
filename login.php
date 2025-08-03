<?php
session_start();
include 'connection.php';

// Uncomment this if you want to redirect logged-in users to the dashboard
// if (isset($_SESSION['username'])) {
//     header('Location: user_dashboard.php');
//     exit();
// }

if (isset($_POST['login_me'])) {
    $u_name = $_POST['u_name'];
    $p_pass = $_POST['pass'];

    // Fix: Typo in variable name ($P_pass should be $p_pass)
    if (empty($u_name) || empty($p_pass)) {
        $error = "Please fill in all fields.";
    } else {
        // NOTE: This method is insecure. See notes below.
        $query = "SELECT * FROM `registration` WHERE username='$u_name' AND password='$p_pass'";
        $result = mysqli_query($connect, $query);

        if (mysqli_num_rows($result) > 0) {
            $_SESSION['username'] = $u_name;
            header('location:patient_dashboard.php');
            exit();
        } else {
            echo "Invalid username or password!";
        }
    }
}

mysqli_close($connect);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="image/logo.png">
    <link rel="stylesheet" href="../clinic_system/css/main.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&family=Roboto&family=Noto+Sans+JP&display=swap" rel="stylesheet">
    <title>https://login.com</title>
</head>

<body>
    <img src="image/signin.png" alt="signin.png" class="image">
    <div class="form-container">
        <form action="login.php" method="POST" class="form">
            <img src="image/logo.png" alt="logo.png" class="logo">
            <div class="header">
                <p>Sign in to CHABS</p>
            </div>

            <div>
                <label for="user" class="user">UserName</label><br>
                <input type="text" name="u_name" required class="u_name">
                <br><br>
            </div>

            <div>
                <label for="pass" class="pas">Password <span class="forgot"><a href="forgot.php" class="forgot1">Forgot password?</a></span></label><br>
                <input type="password" name="pass" required class="pass">
                <br><br>
            </div>

            <input type="submit" name="login_me" value="Login" class="log"><br><br>
        </form>

        <br><br>
        <div class="container">
            Don`t Have an account? | <span><a href="registration_form.php" class="register"></span>Sign Up</a>
        </div>
    </div>

    <div class="container-div">
        <a href="dashboard.php#terms" class="condition">Terms | </a>
        <a href="dashboard.php#terms" class="condition">Privacy | </a>
        <a href="dashboard.php#reviews" class="condition">Contact Chabs</a>
    </div>

</body>

</html>
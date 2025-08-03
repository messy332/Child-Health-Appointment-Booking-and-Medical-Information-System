<?php
session_start();

include 'connection.php';

if (isset($_SESSION['username'])) {
    header('Location: patient_info.php');
    exit();
}

if (isset($_POST['login_me'])) {
    $u_name = $_POST['u_name'];
    $p_pass = $_POST['pass'];

    $query = "SELECT * FROM `registration` WHERE username='$u_name' AND password='$p_pass'";
    $result = mysqli_query($connect, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['username'] = $u_name;
        header('Location: patient_info.php');
        exit();
    } else {
        echo "Invalid username or password!";
    }
}
mysqli_close($connect);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>https://login.com</title>
</head>
<body>
    <form action="login.php" method="POST">
        <div>
            <label for="user">UserName: </label>
            <input type="text" name="u_name" placeholder="Enter your username" required>
            <br><br>
        </div>

        <div>
            <label for="pass">Password: </label>
            <input type="password" name="pass" placeholder="Enter your password" required>
            <br><br>
        </div>
        <a href="registration_form.php">Sign up</a>
        <a href="forgot.php">Forget Password</a>
        <br><br>
        
        <input type="submit" name="login_me" value="Login">
    </form></body>
</html>
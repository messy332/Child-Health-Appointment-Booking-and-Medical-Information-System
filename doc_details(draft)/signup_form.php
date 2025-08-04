<?php
include 'connection.php';

if (isset($_POST['click'])) {
    $userName = mysqli_real_escape_string($connect, $_POST['User Name']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = mysqli_real_escape_string($connect, $_POST['email']);

    $sql = "INSERT INTO `doctor_signup` (`username`, `password`, `email`) VALUES ('$userName', '$password', '$email')";
    if (mysqli_query($connect, $sql)) {
        echo "<script>window.location.href='login_form.php';</script>";
    } else {
        die("Error: " . mysqli_error($connect));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="icon" type="image/png" href="image/LOGO.png">
</head>
<body>
    <form action="signup_form.php" method="POST">
        <div>
            <label for="UserName">Username:</label><br>
            <input type="text" name="UserName" id="UserName" placeholder="e.g. Parminder" required><br>
        </div>
        
        <div>
            <label for="password">Password:</label><br>
            <input type="password" name="password" id="password" placeholder="e.g. 1234" required><br>
        </div>

        <div>
            <label for="email">Email Address:</label><br>
            <input type="email" name="email" id="email" placeholder="e.g. parminder@gmail.com" required><br><br>
        </div>

        <input type="submit" name="click" value="Register now">
    </form>
</body>
</html>

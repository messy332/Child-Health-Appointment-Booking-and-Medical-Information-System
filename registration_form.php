<?php
include 'connection.php';

// Check if the form was submitted
if (isset($_POST['click'])) {
    // Prevent SQL injection
    $userName = $_POST['UserName'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hashing password
    $email =$_POST['email'];

    // SQL Query (Procedural)
    $sql = "INSERT INTO `registration` (`username`, `password`, `email`) VALUES ('$userName', '$password', '$email')";
    $result= mysqli_query($connect, $sql);

    if($result){
        echo "<script>window.location.href='login.php';</script>";
    }else {
        die("Error: " . mysqli_error($connect));
    mysqli_close($connect); // Close the connection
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
    <form action="registration_form.php" method="POST">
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

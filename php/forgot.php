<?php
session_start();
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    // Sanitize input
    $u_name = mysqli_real_escape_string($connect, $_POST['user']);
    $email = mysqli_real_escape_string($connect, $_POST['email']);

    if (empty($u_name) || empty($email)) {
        $error = "Please fill in all fields.";
    } else {
        // Run raw query (unsafe compared to prepared statements, but inputs are escaped)
        $query = "SELECT * FROM registration WHERE username = '$u_name' AND email = '$email'";
        $result = mysqli_query($connect, $query);

        if (mysqli_num_rows($result) > 0) {
            // Save to session
            $_SESSION['reset_username'] = $u_name;
            $_SESSION['reset_email'] = $email;

            header('Location: n_pass.php');
            exit();
        } else {
            $error = "Invalid Username or Email. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="logo1.png">
    <title>Password Recovery</title>
</head>
<body>
    <h2>Password Recovery</h2>
    <?php if (isset($error)): ?>
        <div><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form action="" method="POST">
        <label for="user">Username:</label>
        <input type="text" id="user" name="user" required>
        <br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        <br><br>

        <input type="submit" name="submit" value="Verify Account">
    </form>
</body>
</html>

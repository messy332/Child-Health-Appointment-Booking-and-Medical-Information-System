<?php
session_start();
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $u_name = mysqli_real_escape_string($connect, $_POST['user']);
    $email = mysqli_real_escape_string($connect, $_POST['email']);

    if (empty($u_name) || empty($email)) {
        $error = "Please fill in all fields.";
    } else {
        $query = "SELECT * FROM registration WHERE username = '$u_name' AND email = '$email'";
        $result = mysqli_query($connect, $query);

        if (mysqli_num_rows($result) > 0) {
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
    <title>Password Recovery</title>
    <link rel="icon" type="image/png" href="logo1.png">
    <link rel="stylesheet" href="css/forgot.css">
</head>

<body>
    <div class="floating-box">
        <h2>Password Recovery</h2>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <label for="user">Username:</label>
            <input type="text" id="user" name="user" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <input type="submit" name="submit" value="Enter and Change Password">
        </form>
    </div>
    
    <script src="script.js"></script>
</body>
</html>

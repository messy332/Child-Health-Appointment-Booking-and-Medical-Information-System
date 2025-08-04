<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['reset_username']) || !isset($_SESSION['reset_email'])) {
    header('Location: forgot.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $n_pass = $_POST['n_pass'];
    $c_pass = $_POST['c_pass'];
    $username = $_SESSION['reset_username'];

    if (empty($n_pass) || empty($c_pass)) {
        $error = "Please fill in all fields.";
    } elseif ($n_pass !== $c_pass) {
        $error = "Passwords do not match.";
    } elseif (strlen($n_pass) < 8) {
        $error = "Password must be at least 8 characters long.";
    } else {
        $hashed_password = password_hash($n_pass, PASSWORD_DEFAULT);

        $query = "UPDATE registration SET password = ? WHERE username = ?";
        $stmt = mysqli_prepare($connect, $query);
        mysqli_stmt_bind_param($stmt, "ss", $hashed_password, $username);

        if (mysqli_stmt_execute($stmt)) {
            unset($_SESSION['reset_username']);
            unset($_SESSION['reset_email']);

            echo "<script>
                    alert('Password updated successfully.');
                    window.location.href = 'login.php';
                  </script>";
            exit();
        } else {
            $error = "Error updating password. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
    <link rel="stylesheet" href="css/n_pass.css">
    <link rel="icon" type="image/png" href="logo1.png">
</head>
<body>
    <div class="floating-box">
        <h2>Change Password</h2>
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form action="" method="POST">
            <label for="n_pass">New Password:</label>
            <input type="password" name="n_pass" required>

            <label for="c_pass">Confirm Password:</label>
            <input type="password" name="c_pass" required>

            <input type="submit" name="submit" value="Change Password">
        </form>
    </div>

    <script src="js/n_pass.js"></script>
</body>
</html>

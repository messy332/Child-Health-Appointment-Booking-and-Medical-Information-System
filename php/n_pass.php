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
        $hashed_password = $n_pass;
        // $hashed_password = password_hash($n_pass, PASSWORD_DEFAULT);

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
    <link rel="icon" type="image/png" href="image/logo.png">
</head>
<style>
    body {
        background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
            url('image/clinic.jpg') no-repeat center center fixed;
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-family: 'Montserrat', 'Roboto', 'Noto Sans JP', sans-serif;
    }
</style>

<body>
    <div class="floating-box">
        <img src="image/logo.png" alt="logo.png" style="width: 80px; height: 80px; margin: 0px 0px 0px 125px">
        <h2 style="font-family: 'Open Sans', 'Noto Sans Japanese', 'Noto Sans TC', 'sans-serif';">Change Password</h2>

        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <label for="n_pass" style="font-weight: normal; font-family: 'Open Sans', 'Noto Sans Japanese', 'Noto Sans TC', 'sans-serif';">New Password</label>
            <input type="password" name="n_pass" required>

            <label for="c_pass" style="font-weight: normal; font-family: 'Open Sans', 'Noto Sans Japanese', 'Noto Sans TC', 'sans-serif';">Confirm Password</label>
            <input type="password" name="c_pass" required>

            <input type="submit" name="submit" value="Change Password" onmouseover="this.style.background='#4FC3F7'" ;
                onmouseout="this.style.background='#608BC1'">
        </form>
    </div>

    <script src="js/n_pass.js"></script>
</body>

</html>
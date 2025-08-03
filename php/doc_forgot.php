<?php
session_start();
if (isset($_SESSION['doctor_username'])) {
    header('Location: doctor_dashboard.php');
    exit();
}

include 'connection.php';

if (isset($_POST['submit'])) {
    $u_name = mysqli_real_escape_string($connect, $_POST['user']);

    if (empty($u_name)) {
        $error = "Please fill in all fields.";
    } else {
        $query = "SELECT * FROM doctor_registration WHERE username = '$u_name'";
        $result = mysqli_query($connect, $query);

        if (mysqli_num_rows($result) > 0) {
            $_SESSION['reset_username'] = $u_name;

            header('Location: doc_newpass.php');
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
    <link rel="icon" type="image/png" href="image/logo.png">
    <link rel="stylesheet" href="css/forgot.css">
</head>

<body style="background: #F6F8FA;font-size:16px; font-family: 'Open Sans', 'Noto Sans Japanese', 'Noto Sans TC', 'sans-serif';">
    <div class="floating-box">
        <img src="image/logo.png" alt="logo.png" style="width: 80px; height: 80px; margin: 0px 0px 0px 125px">
        <h2 style="font-family: 'Open Sans', 'Noto Sans Japanese', 'Noto Sans TC', 'sans-serif';">Password Recovery</h2>

        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <label for="user" style="font-weight: normal">Username</label>
            <input type="text" id="user" name="user" required>

            <input type="submit" name="submit" value="Change Password" onmouseover="this.style.background='#4FC3F7'" ;
                onmouseout="this.style.background='#608BC1'">
        </form>
    </div>

    <script src="script.js"></script>
</body>

</html>
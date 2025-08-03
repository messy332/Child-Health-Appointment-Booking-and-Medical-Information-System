<?php

session_start();

include 'connection.php';

$errors = [];
$formData = [];

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM `doctor_registration` WHERE ID=$id";
    $result = mysqli_query($connect, $sql);

    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $user = trim($_POST['uname']);
    $pass = $_POST['pass'];

    // Validate username
    if (empty($user)) {
        $errors['username'] = "Username is required";
    }

    // Validate password
    if (empty($pass)) {
        $errors['password'] = "Password is required";
    } elseif (strlen($pass) < 8) {
        $errors['password'] = "Password must be at least 8 characters";
    }

    // Save form data for repopulating the form
    $formData = [
        'username' => $user
    ];

    // If no errors, proceed with update
    if (empty($errors)) {
        $sql = "UPDATE `doctor_registration` SET `username`='$user', `password`='$pass' WHERE ID = $id";
        $result = mysqli_query($connect, $sql);

        if ($result) {
            header('location: admin.php#doctor');
            exit();
        } else {
            $errors['general'] = "Update failed. Please try again.";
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
    <title>doctor/login</title>
</head>
<style rel="stylesheet">
    .errors {
        color: red;
        margin-bottom: 1rem;
        text-align: center;
    }
</style>

<body>
    <img src="image/signin.png" alt="signin.png" class="image">
    <div class="form-container">
        <form action="" method="POST" class="form">
            <img src="image/logo.png" alt="logo.png" class="logo">
            <div class="header">
                <p>Sign in to CHABS</p>
            </div>

            <?php if (isset($errors['general'])): ?>
                <div class="error-message general errors"><?php echo $errors['general']; ?></div>
            <?php endif; ?>

            <input type="hidden" name="id" value="<?php echo $row['ID']; ?>">
            <div>
                <label for="user" class="user">UserName</label><br>
                <input type="text" name="uname" class="u_name <?php echo isset($errors['username']) ? 'error' : ''; ?>"
                    value="<?php echo isset($formData['username']) ? htmlspecialchars($formData['username']) : $row['username']; ?>" required>
                <?php if (isset($errors['username'])): ?>
                    <div class="error-message errors"><?php echo $errors['username']; ?></div>
                <?php endif; ?>
                <br><br>
            </div>

            <div>
                <label for="pass" class="pas">Password <span class="forgot"><a href="#" class="forgot1">Forgot password?</a></span></label><br>
                <input type="password" name="pass" class="pass <?php echo isset($errors['password']) ? 'error' : ''; ?>"
                    value="<?php echo isset($formData['password']) ? htmlspecialchars($formData['password']) : $row['password']; ?>" required>
                <?php if (isset($errors['password'])): ?>
                    <div class="error-message errors"><?php echo $errors['password']; ?></div>
                <?php endif; ?>
                <br><br>
            </div>

            <input type="submit" name="update" value="UPDATE" class="log"><br><br>
        </form>

        <br><br>
        <div class="container">
            Don`t Have an account? | <span><a href=" doctor_registration.php" class="register"></span>Sign Up</a>
        </div>
    </div>

    <div class="container-div">
        <a href="dashboard.php#terms" class="condition">Terms | </a>
        <a href="dashboard.php#terms" class="condition">Privacy | </a>
        <a href="dashboard.php#reviews" class="condition">Contact Chabs</a>
    </div>

</body>

</html>
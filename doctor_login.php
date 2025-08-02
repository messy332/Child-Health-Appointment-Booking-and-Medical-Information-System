<?php
session_start();

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// Check if user is already logged in
if (isset($_SESSION['doctor_username'])) {
    header('Location: doctor_dashboard.php');
    exit();
}

include 'connection.php';

$errors = [];
$formData = [];

if (isset($_POST['login_me'])) {
    $u_name = trim($_POST['u_name']);
    $p_pass = $_POST['pass'];

    // Validate username
    if (empty($u_name)) {
        $errors['username'] = "Username is required";
    }

    // Validate password
    if (empty($p_pass)) {
        $errors['password'] = "Password is required";
    }

    // Save form data for repopulating the form
    $formData = [
        'username' => $u_name
    ];

    // If no validation errors, proceed with login
    if (empty($errors)) {
        $query = "SELECT * FROM `doctor_registration` WHERE username='$u_name' AND password='$p_pass'";
        $result = mysqli_query($connect, $query);

        if (mysqli_num_rows($result) > 0) {
            $_SESSION['doctor_username'] = $u_name;
            echo '<!DOCTYPE html>
            <html>
            <head>
                <link rel="stylesheet" href="css/preload.css">
                <link rel="icon" type="image/jpg" href="image/logo.jpg">
            </head>
            <body>
                <div class="preloader" id="preloader">
                    <img src="image/logo.png" alt="CHABS Logo">
                </div>
                <script>
                    setTimeout(function() {
                        window.location.href = "doctor_dashboard.php";
                    }, 2000);
                </script>
            </body>
            </html>';
            exit();
        } else {
            $errors['general'] = "Invalid username or password!";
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
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link rel="icon" type="image/png" href="image/logo.png">
    <link rel="stylesheet" href="../clinic_system/css/main.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&family=Roboto&family=Noto+Sans+JP&display=swap" rel="stylesheet">
    <title>doctor/login</title>
    <script>
        // Prevent back button navigation
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function() {
            window.history.pushState(null, "", window.location.href);
        };

        // Check login status periodically
        function checkLogin() {
            fetch('check_session.php')
                .then(response => response.json())
                .then(data => {
                    if (data.logged_in) {
                        window.location.href = 'doctor_dashboard.php';
                    }
                });
        }
        setInterval(checkLogin, 1000);
    </script>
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
        <form action="doctor_login.php" method="POST" class="form">
            <img src="image/logo.png" alt="logo.png" class="logo">
            <div class="header">
                <p>Sign in to CHABS</p>
            </div>

            <?php if (isset($errors['general'])): ?>
                <div class="error-message errors">
                    <?php echo htmlspecialchars($errors['general']); ?>
                </div>
            <?php endif; ?>

            <div>
                <label for="user" class="user">UserName</label><br>
                <input type="text" name="u_name" class="u_name <?php echo isset($errors['username']) ? 'error' : ''; ?>"
                    value="<?php echo isset($formData['username']) ? htmlspecialchars($formData['username']) : ''; ?>" required>
                <?php if (isset($errors['username'])): ?>
                    <div class="error-message errors"><?php echo $errors['username']; ?></div>
                <?php endif; ?>
                <br><br>
            </div>

            <div>
                <label for="pass" class="pas">Password <span class="forgot"><a href="doc_forgot.php" class="forgot1">Forgot password?</a></span></label><br>
                <input type="password" name="pass" class="pass <?php echo isset($errors['password']) ? 'error' : ''; ?>" required>

                <?php if (isset($errors['password'])): ?>
                    <div class="error-message errors"><?php echo $errors['password']; ?></div>
                <?php endif; ?>
                <br><br>
            </div>

            <input type="submit" name="login_me" value="Login" class="log" style="padding: 7px 10px 7px 20px; width: 116%;"><br><br>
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
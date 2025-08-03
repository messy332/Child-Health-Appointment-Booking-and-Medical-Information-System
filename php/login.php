<?php
session_start();

// Check if user is already logged in
if (isset($_SESSION['session_user'])) {
    header('Location: admin.php');
    exit();
} elseif (isset($_SESSION['doctor_username'])) {
    header('Location: doctor_dashboard.php');
    exit();
} elseif (isset($_SESSION['username'])) {
    header('Location: patient_dashboard.php');
    exit();
}

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
header("Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0");

// Add JavaScript to prevent back button
echo '<script>
    window.history.pushState(null, "", window.location.href);
    window.onpopstate = function() {
        window.history.pushState(null, "", window.location.href);
    };
</script>';

// If user completed registration process
if (isset($_SESSION['registration_complete'])) {
    // Clear registration session
    unset($_SESSION['registration_complete']);
    unset($_SESSION['temp_username']);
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
    // if (empty($errors)) {
    //     // First check admin table
    //     $admin_query = "SELECT * FROM `admin` WHERE username='$u_name' AND password='$p_pass'";
    //     $admin_result = mysqli_query($connect, $admin_query);

    //     if (mysqli_num_rows($admin_result) > 0) {
    //         $_SESSION['admin_username'] = $u_name;
    //         $_SESSION['logged_in'] = true;
    //         header('location: admin.php');
    //         exit();
    //     }

    // If not admin, check regular users
    $query = "SELECT * FROM `registration` WHERE username='$u_name' AND password='$p_pass'";
    $result = mysqli_query($connect, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['username'] = $u_name;
        $_SESSION['logged_in'] = true;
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
                    window.location.href = "patient_dashboard.php";
                }, 2000);
            </script>
        </body>
        </html>';
        exit();
    } else {
        $errors['general'] = "Invalid username or password!";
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
    <link rel="icon" type="../image/png" href="../image/logo.png">
    <link rel="stylesheet" href="../css/main.css?<?php echo time(); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&family=Roboto&family=Noto+Sans+JP&display=swap" rel="stylesheet">
    <title>https://login.com</title>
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
                        switch (data.role) {
                            case 'admin':
                                window.location.href = 'admin.php';
                                break;
                            case 'doctor':
                                window.location.href = 'doctor_dashboard.php';
                                break;
                            case 'patient':
                                window.location.href = 'patient_dashboard.php';
                                break;
                        }
                    }
                });
        }
        setInterval(checkLogin, 1000);

        // Clear browser history on page load
        window.onload = function() {
            if (window.performance && window.performance.navigation.type === window.performance.navigation.TYPE_BACK_FORWARD) {
                window.location.href = 'login.php';
            }
        };
    </script>
</head>
<style rel="stylesheet">
    .errors {
        color: red;
        margin-bottom: 1rem;
        text-align: center;
    }
</style>

<body onload="checkLogin();" onpageshow="if (event.persisted) checkLogin();" onunload="">
    <img src="../image/signin.png" alt="signin.png" class="image">
    <div class="form-container">
        <form action="login.php" method="POST" class="form">
            <img src="../image/logo.png" alt="logo.png" class="logo">
            <div class="header">
                <p>Sign in to CHABS</p>
            </div>

            <?php if (isset($errors['general'])): ?>
                <div class="error-message general errors"><?php echo $errors['general']; ?></div>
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
                <label for="pass" class="pas">Password <span class="forgot"><a href="forgot.php" class="forgot1">Forgot password?</a></span></label><br>
                <input type="password" name="pass" class="pass <?php echo isset($errors['password']) ? 'error' : ''; ?>" required>
                <?php if (isset($errors['password'])): ?>
                    <div class="error-message errors"><?php echo $errors['password']; ?></div>
                <?php endif; ?>
                <br><br>
            </div>

            <input type="submit" name="login_me" value="Login" class="log"><br><br>
        </form>

        <br><br>
        <div class="container">
            Don`t Have an account? | <span><a href="registration_form.php" class="register"></span>Sign Up</a>
        </div>
    </div>

    <div class="container-div">
        <a href="dashboard.php#terms" class="condition">Terms | </a>
        <a href="dashboard.php#terms" class="condition">Privacy | </a>
        <a href="dashboard.php#reviews" class="condition">Contact Chabs</a>
    </div>

</body>

</html>
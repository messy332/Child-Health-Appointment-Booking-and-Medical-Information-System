<?php
session_start();

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// Check if user is already logged in
if (isset($_SESSION['session_user'])) {
    header('Location: admin.php');
    exit();
}

$error = "";
if (isset($_POST['login_me'])) {
    $user = 'admin';
    $pass = '123';

    $u_name = $_POST['user'];
    $p_pass = $_POST['pass'];

    if ($u_name === $user && $p_pass === $pass) {
        $_SESSION['session_user'] = $user;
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
                    window.location.href = "admin.php";
                }, 2000);
            </script>
        </body>
        </html>';
        exit();
    } else {
        $error = '<p style="color: red; font-size: 10px; margin: 10px 0px 10px 10px;">Invalid username and password</p>';
    }
}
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
    <title>admin/login</title>
    <script>
        // Prevent back button navigation
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function() {
            window.history.pushState(null, "", window.location.href);
        };

        // Check if user is logged in
        function checkLogin() {
            fetch('check_session.php')
                .then(response => response.json())
                .then(data => {
                    if (data.logged_in) {
                        window.location.href = 'admin.php';
                    }
                });
        }

        // Check login status periodically
        setInterval(checkLogin, 1000);
    </script>
</head>

<body>
    <img src="image/signin.png" alt="signin.png" class="image">
    <div class="form-container">
        <form action="" method="POST" class="form">
            <img src="image/logo.png" alt="logo.png" class="logo">
            <div class="header">
                <p>Sign in to CHABS</p>

                <?php echo $error; ?>
            </div>

            <div>
                <label for="user" class="user">UserName</label><br>
                <input type="text" name="user" required class="u_name">
                <br><br>
            </div>

            <div>
                <label for="pass" class="pas">Password </label><br>
                <input type="password" name="pass" required class="pass">
                <br><br>
            </div>

            <input type="submit" name="login_me" value="Login" class="log"><br><br>
        </form>

        <br><br>
    </div>

    <div class="container-div">
        <a href="dashboard.php#terms" class="condition">Terms | </a>
        <a href="dashboard.php#terms" class="condition">Privacy | </a>
        <a href="dashboard.php#reviews" class="condition">Contact Chabs</a>
    </div>

</body>

</html>
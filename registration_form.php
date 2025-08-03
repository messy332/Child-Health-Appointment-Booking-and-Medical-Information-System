<?php
session_start();

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
header("Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0");

// Check if user is already logged in
if (isset($_SESSION['username'])) {
    header('Location: patient_dashboard.php');
    exit();
}

include 'connection.php';
$errors = [];
$formData = [];

// Check if the form was submitted
if (isset($_POST['click'])) {
    $userName = trim($_POST['UserName']);
    $password = $_POST['password'];
    $email = trim($_POST['email']);
    $cpass = $_POST['cpass'];

    if (strlen($userName) < 3) {
        $errors['username'] = "Username must be at least 3 characters";
    } elseif (strlen($password) < 8) {
        $errors['password'] = "Password must be at least 8 characters";
    } elseif (empty($cpass)) {
        $errors['cpass'] = "Please confirm your password";
    } elseif ($password !== $cpass) {
        $errors['cpass'] = "Passwords do not match";
    } else {
        $checkEmail = "SELECT * FROM registration WHERE email = '$email'";
        $result = mysqli_query($connect, $checkEmail);

        if (mysqli_num_rows($result) > 0) {
            $errors['email'] = "This email is already registered";
        } else {
            $sql = "INSERT INTO `registration` (`username`, `password`, `email`) VALUES ('$userName', '$password', '$email')";
            $result = mysqli_query($connect, $sql);

            if ($result) {
                $_SESSION['registration_complete'] = true;
                $_SESSION['temp_username'] = $userName;
                header("Location: patient_info.php");
                exit();
            } else {
                $errors['general'] = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link rel="stylesheet" href="../clinic_system/css/main.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&family=Roboto&family=Noto+Sans+JP&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="image/logo.png">
    <title>SignUp - CHABS</title>
    <script>
        // Prevent back button navigation
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function() {
            window.history.pushState(null, "", window.location.href);
        };

        // Clear browser history on page load
        window.onload = function() {
            if (window.performance && window.performance.navigation.type === window.performance.navigation.TYPE_BACK_FORWARD) {
                window.location.href = 'patient_dashboard.php';
            }
        };

        // Check login status periodically
        function checkLogin() {
            fetch('check_session.php')
                .then(response => response.json())
                .then(data => {
                    if (data.logged_in) {
                        window.location.href = 'patient_dashboard.php';
                    }
                });
        }
        setInterval(checkLogin, 1000);
    </script>
</head>

<body>
    <aside class="body">
        <div class="head2">
            <p>Access pediatric appointments, child medical records, and telemedicine — all in one secure place.</p>
        </div>

        <div class="head1">
            <p>Create your free CHABS account</p>
        </div>

        <div class="head3">
            <p>See what's included</p>
            <p id="show" onclick="show()">▼</p>
        </div>

        <div class="head4" id="show1">
            <p>&check;Book child health appointments<br>
                &check;View doctor's prescriptions<br>
                &check;Access medical history<br>
                &check;Receive health tips & reminders</p>
        </div>

        <script>
            function show() {
                const show1 = document.getElementById("show1");
                const arrow = document.getElementById("show");

                if (show1.style.display === "none") {
                    show1.style.display = "block";
                    arrow.textContent = "▲";
                } else {
                    show1.style.display = "none";
                    arrow.textContent = "▼";
                }
            }
        </script>
    </aside>
    </div>
    <img src="image/footer.jpg" alt="footer.jpg" class="footer">
    <div>
        <img src="image/logo.png" alt="logo.png" class="logo1">
        <div class="head7">
            <p>Sign in to CHABS</p>
        </div>
        <form action="registration_form.php" method="POST" class="signin">
            <div>
                <label for="UserName">Username </label><br>
                <input type="text" name="UserName" id="UserName" class="user <?php echo isset($errors['username']) ? 'error' : ''; ?>"
                    value="<?php echo isset($formData['username']) ? htmlspecialchars($formData['username']) : ''; ?>" required><br>
                <?php if (isset($errors['username'])): ?>
                    <div class="error-message"><?php echo $errors['username']; ?></div>
                <?php endif; ?>
            </div>

            <div>
                <label for="email">Email Address </label><br>
                <input type="email" name="email" id="email" class="email <?php echo isset($errors['email']) ? 'error' : ''; ?>"
                    value="<?php echo isset($formData['email']) ? htmlspecialchars($formData['email']) : ''; ?>" required><br>
                <?php if (isset($errors['email'])): ?>
                    <div class="error-message"><?php echo $errors['email']; ?></div>
                <?php endif; ?>
            </div>

            <div>
                <label for="password">Password </label><br>
                <input type="password" name="password" id="password" class="passs <?php echo isset($errors['password']) ? 'error' : ''; ?>" required><br>
                <?php if (isset($errors['password'])): ?>
                    <div class="error-message"><?php echo $errors['password']; ?></div>
                <?php endif; ?>
            </div>

            <div>
                <label for="cpass">Confirm Password </label><br>
                <input type="password" name="cpass" id="cpass" class="cpass <?php echo isset($errors['cpass']) ? 'error' : ''; ?>" required><br>
                <?php if (isset($errors['cpass'])): ?>
                    <div class="error-message"><?php echo $errors['cpass']; ?></div>
                <?php endif; ?>
            </div>

            <?php if (isset($errors['general'])): ?>
                <div class="error-message general"><?php echo $errors['general']; ?></div>
            <?php endif; ?>

            <br>
            <input type="submit" name="click" value="Register now" class="sub">
            <br><br><br><br>

            <div>Already Have an Account? | <a href="login.php" class="sign">Sign in</a></div>
            <br><br>
        </form>
        <br><br><br><br><br>
        <div class="container-div1">
            <a href="dashboard.php#terms" class="condition1">Terms | </a>
            <a href="dashboard.php#terms" class="condition1">Privacy | </a>
            <a href="dashboard.php#reviews" class="condition1">Contact Chabs</a>
        </div>
    </div>
</body>

</html>
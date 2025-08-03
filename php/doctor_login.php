<?php
session_start();

include 'connection.php';

// if (isset($_SESSION['username'])) {
//     header('Location: user_dashboard.php');
//     exit();
// }

if (isset($_POST['login_me'])) {
    $u_name = $_POST['u_name'];
    $p_pass = $_POST['pass'];

    $query = "SELECT * FROM `doctor_registration` WHERE username='$u_name' AND password='$p_pass'";
    $result = mysqli_query($connect, $query);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['doctor_username'] = $u_name;
        header('location: doctor_dashboard.php');
        exit();
    } else {
        $error = "Invalid username or password";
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
    <link rel="stylesheet" href="../clinic_system/css/validation.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&family=Roboto&family=Noto+Sans+JP&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>Doctor Login - CHABS</title>
    <style>
        .login-error {
            background-color: #fff3f3;
            color: #dc3545;
            padding: 10px 15px;
            border-radius: 5px;
            margin: 0 auto 20px;
            text-align: center;
            max-width: 300px;
            border: 1px solid #ffcdd2;
        }

        .form-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        .form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header p {
            font-size: 24px;
            color: #102E50;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 16px;
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
            padding: 5px;
            z-index: 10;
        }

        .forgot {
            float: right;
            font-size: 14px;
        }

        .forgot a {
            color: #2980b9;
            text-decoration: none;
        }

        .forgot a:hover {
            text-decoration: underline;
        }

        .log {
            width: 100%;
            padding: 12px;
            background: #102E50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .log:hover {
            background: #2980b9;
        }

        .container {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .container a {
            color: #2980b9;
            text-decoration: none;
        }

        .container a:hover {
            text-decoration: underline;
        }

        .logo {
            display: block;
            margin: 0 auto 20px;
            height: 60px;
            width: auto;
        }

        .image {
            max-width: 100%;
            height: auto;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <img src="image/signin.png" alt="signin.png" class="image">
    <div class="form-container">
        <form action="doctor_login.php" method="POST" class="form">
            <img src="image/logo.png" alt="logo.png" class="logo">
            <div class="header">
                <p>Sign in to CHABS</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="login-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="u_name" id="username" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="password">
                    Password
                    <span class="forgot">
                        <a href="forgot.php">Forgot password?</a>
                    </span>
                </label>
                <div class="password-container">
                    <input type="password" name="pass" id="password" class="form-control" required>
                    <span class="password-toggle" onclick="togglePassword()">
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </span>
                </div>
            </div>

            <button type="submit" name="login_me" class="log">Login</button>
        </form>

        <div class="container">
            Don't have an account? | <a href="doctor_registration.php">Sign Up</a>
        </div>

        <div class="container-div">
            <a href="dashboard.php#terms" class="condition">Terms</a> |
            <a href="dashboard.php#terms" class="condition">Privacy</a> |
            <a href="dashboard.php#reviews" class="condition">Contact Chabs</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const username = document.getElementById('username');
            const password = document.getElementById('password');

            form.addEventListener('submit', function(e) {
                if (username.value.trim() === '' || password.value.trim() === '') {
                    e.preventDefault();
                    const error = document.querySelector('.login-error') || document.createElement('div');
                    error.className = 'login-error';
                    error.textContent = 'Please fill in all fields';
                    if (!document.querySelector('.login-error')) {
                        form.insertBefore(error, form.firstChild);
                    }
                }
            });
        });

        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>

</html>
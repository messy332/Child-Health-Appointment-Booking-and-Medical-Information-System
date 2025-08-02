<?php
session_start();
include 'connection.php';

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

$errors = [];
$formData = [];

if (isset($_POST['sub'])) {
    // doctor_details fields
    $f_name = trim($_POST['f_name']);
    $l_name = trim($_POST['l_name']);
    $email = trim($_POST['email']);
    $contact_number = trim($_POST['contact_number']);
    $specialization = trim($_POST['specialization']);
    $license_number = trim($_POST['license_number']);

    // doctor_registration fields
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Validate first name
    if (empty($f_name)) {
        $errors['f_name'] = "First name is required";
    } elseif (!preg_match("/^[a-zA-Z ]*$/", $f_name)) {
        $errors['f_name'] = "Only letters and spaces allowed";
    }

    // Validate last name
    if (empty($l_name)) {
        $errors['l_name'] = "Last name is required";
    } elseif (!preg_match("/^[a-zA-Z ]*$/", $l_name)) {
        $errors['l_name'] = "Only letters and spaces allowed";
    }

    // Validate email
    if (empty($email)) {
        $errors['email'] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format";
    } else {
        // Check if email already exists
        $checkEmail = mysqli_query($connect, "SELECT * FROM doctor_details WHERE Email = '$email'");
        if (mysqli_num_rows($checkEmail) > 0) {
            $errors['email'] = "This email is already registered";
        }
    }

    // Validate contact number
    if (empty($contact_number)) {
        $errors['contact_number'] = "Contact number is required";
    } elseif (!preg_match("/^[0-9]{10,15}$/", $contact_number)) {
        $errors['contact_number'] = "Invalid contact number format";
    }

    // Validate specialization
    if (empty($specialization)) {
        $errors['specialization'] = "Specialization is required";
    }

    // Validate license number
    if (empty($license_number)) {
        $errors['license_number'] = "License number is required";
    }

    // Validate username
    if (empty($username)) {
        $errors['username'] = "Username is required";
    } elseif (strlen($username) < 3) {
        $errors['username'] = "Username must be at least 3 characters";
    } else {
        // Check if username already exists
        $checkUsername = mysqli_query($connect, "SELECT * FROM doctor_registration WHERE username = '$username'");
        if (mysqli_num_rows($checkUsername) > 0) {
            $errors['username'] = "This username is already taken";
        }
    }

    // Validate password
    if (empty($password)) {
        $errors['password'] = "Password is required";
    } elseif (strlen($password) < 8) {
        $errors['password'] = "Password must be at least 8 characters";
    }

    // Save form data for repopulating the form
    $formData = [
        'f_name' => $f_name,
        'l_name' => $l_name,
        'email' => $email,
        'contact_number' => $contact_number,
        'specialization' => $specialization,
        'license_number' => $license_number,
        'username' => $username
    ];

    // If no validation errors, proceed with registration
    if (empty($errors)) {
        // Escape all inputs for security
        $f_name = mysqli_real_escape_string($connect, $f_name);
        $l_name = mysqli_real_escape_string($connect, $l_name);
        $email = mysqli_real_escape_string($connect, $email);
        $contact_number = mysqli_real_escape_string($connect, $contact_number);
        $specialization = mysqli_real_escape_string($connect, $specialization);
        $license_number = mysqli_real_escape_string($connect, $license_number);
        $username = mysqli_real_escape_string($connect, $username);
        $password = mysqli_real_escape_string($connect, $password);

        // STEP 1: doctor_details first
        $sql1 = "INSERT INTO `doctor_details`(`F_name`, `L_name`, `Email`, `Contact`, `Specialization`, `License_no.`) 
                 VALUES ('$f_name','$l_name','$email','$contact_number','$specialization','$license_number')";
        $data1 = mysqli_query($connect, $sql1);

        if ($data1) {
            // STEP 2: Get the auto-generated ID
            $doctor_id = mysqli_insert_id($connect);

            // STEP 3: Insert into doctor_registration using the same ID
            $sql = "INSERT INTO `doctor_registration`(`ID`, `username`, `password`) 
                    VALUES ('$doctor_id','$username','$password')";
            $data = mysqli_query($connect, $sql);

            if ($data) {
                $_SESSION['success_message'] = "Doctor successfully registered!";
                header('Location: doctor_login.php');
                exit();
            } else {
                $errors['general'] = "Error in doctor registration: " . mysqli_error($connect);
            }
        } else {
            $errors['general'] = "Error in doctor details: " . mysqli_error($connect);
        }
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
    <title>doctor/registration</title>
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

        // Clear form data on page load
        window.onload = function() {
            if (window.performance && window.performance.navigation.type === window.performance.navigation.TYPE_BACK_FORWARD) {
                window.location.href = 'doctor_login.php';
            }
        };
    </script>
    <style>
        .registration-form {
            max-width: 800px;
            margin: 20px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }

        .form-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .form-group {
            flex: 0 0 48%;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            border-color: #4a90e2;
            outline: none;
        }

        .form-group input.error {
            border-color: #e74c3c;
        }

        .error-message {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
        }

        .general-error {
            background-color: #fee;
            color: #e74c3c;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        .section-title {
            color: #2c3e50;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
        }

        .submit-btn {
            background-color: #4a90e2;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            margin-top: 20px;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #357abd;
        }

        .logo-container {
            margin: 0px 0px 0px 280px;
            margin-bottom: 30px;
        }

        .logo-container img {
            max-width: 150px;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h2 {
            color: #2c3e50;
            font-size: 24px;
            margin: 0;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .login-link a {
            color: #4a90e2;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="registration-form">
        <div class="logo-container">
            <img src="image/logo.png" alt="CHABS Logo" class="logo">
        </div>
        <div class="form-header">
            <h2>Doctor Registration</h2>
        </div>

        <?php if (isset($errors['general'])): ?>
            <div class="general-error">
                <?php echo $errors['general']; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="section-title">Account Information</div>
            <div class="form-row">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username"
                        class="<?php echo isset($errors['username']) ? 'error' : ''; ?>"
                        value="<?php echo isset($formData['username']) ? htmlspecialchars($formData['username']) : ''; ?>" required>

                    <?php if (isset($errors['username'])): ?>
                        <div class="error-message"><?php echo $errors['username']; ?></div>
                    <?php endif; ?>

                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password"
                        class="<?php echo isset($errors['password']) ? 'error' : ''; ?>" required>

                    <?php if (isset($errors['password'])): ?>
                        <div class="error-message"><?php echo $errors['password']; ?></div>
                    <?php endif; ?>

                </div>
            </div>

            <div class="section-title">Personal Information</div>
            <div class="form-row">
                <div class="form-group">
                    <label for="f_name">First Name</label>
                    <input type="text" id="f_name" name="f_name"
                        class="<?php echo isset($errors['f_name']) ? 'error' : ''; ?>"
                        value="<?php echo isset($formData['f_name']) ? htmlspecialchars($formData['f_name']) : ''; ?>" required>

                    <?php if (isset($errors['f_name'])): ?>
                        <div class="error-message"><?php echo $errors['f_name']; ?></div>
                    <?php endif; ?>

                </div>
                <div class="form-group">
                    <label for="l_name">Last Name</label>
                    <input type="text" id="l_name" name="l_name"
                        class="<?php echo isset($errors['l_name']) ? 'error' : ''; ?>"
                        value="<?php echo isset($formData['l_name']) ? htmlspecialchars($formData['l_name']) : ''; ?>" required>

                    <?php if (isset($errors['l_name'])): ?>
                        <div class="error-message"><?php echo $errors['l_name']; ?></div>
                    <?php endif; ?>

                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email"
                        class="<?php echo isset($errors['email']) ? 'error' : ''; ?>"
                        value="<?php echo isset($formData['email']) ? htmlspecialchars($formData['email']) : ''; ?>" required>

                    <?php if (isset($errors['email'])): ?>
                        <div class="error-message"><?php echo $errors['email']; ?></div>
                    <?php endif; ?>

                </div>
                <div class="form-group">
                    <label for="contact_number">Contact Number</label>
                    <input type="tel" id="contact_number" name="contact_number"
                        class="<?php echo isset($errors['contact_number']) ? 'error' : ''; ?>"
                        value="<?php echo isset($formData['contact_number']) ? htmlspecialchars($formData['contact_number']) : ''; ?>" required>

                    <?php if (isset($errors['contact_number'])): ?>
                        <div class="error-message"><?php echo $errors['contact_number']; ?></div>
                    <?php endif; ?>

                </div>
            </div>

            <div class="section-title">Professional Information</div>
            <div class="form-row">
                <div class="form-group">
                    <label for="specialization">Specialization</label>
                    <input type="text" id="specialization" name="specialization"
                        class="<?php echo isset($errors['specialization']) ? 'error' : ''; ?>"
                        value="<?php echo isset($formData['specialization']) ? htmlspecialchars($formData['specialization']) : ''; ?>" required>
                    <?php if (isset($errors['specialization'])): ?>
                        <div class="error-message"><?php echo $errors['specialization']; ?></div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="license_number">License Number</label>
                    <input type="text" id="license_number" name="license_number"
                        class="<?php echo isset($errors['license_number']) ? 'error' : ''; ?>"
                        value="<?php echo isset($formData['license_number']) ? htmlspecialchars($formData['license_number']) : ''; ?>" required>
                    <?php if (isset($errors['license_number'])): ?>
                        <div class="error-message"><?php echo $errors['license_number']; ?></div>
                    <?php endif; ?>
                </div>
            </div>

            <button type="submit" class="submit-btn" name="sub">Register as Doctor</button>
        </form>

        <div class="login-link">
            Already have an account? <a href="doctor_login.php">Sign in here</a>
        </div>
    </div>

    <div class="container-div">
        <a href="dashboard.php#terms" class="condition">Terms</a> |
        <a href="dashboard.php#terms" class="condition">Privacy</a> |
        <a href="dashboard.php#reviews" class="condition">Contact Chabs</a>
    </div>
</body>

</html>
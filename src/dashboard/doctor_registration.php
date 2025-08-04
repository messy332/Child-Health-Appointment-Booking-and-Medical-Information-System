<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($connect, $_POST['username']);
    $password = mysqli_real_escape_string($connect, $_POST['password']);
    $email = mysqli_real_escape_string($connect, $_POST['email']);
    $f_name = mysqli_real_escape_string($connect, $_POST['f_name']);
    $l_name = mysqli_real_escape_string($connect, $_POST['l_name']);
    $specialization = mysqli_real_escape_string($connect, $_POST['specialization']);
    $license_number = mysqli_real_escape_string($connect, $_POST['license_number']);
    $contact_number = mysqli_real_escape_string($connect, $_POST['contact_number']);

    // First, check if username or email already exists
    $check_query = "SELECT * FROM registration WHERE username = '$username' OR email = '$email'";
    $check_result = mysqli_query($connect, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $error_message = "Username or email already exists!";
    } else {
        // Insert into registration table with user_type as doctor
        $insert_user = "INSERT INTO registration (username, password, email, user_type) 
                        VALUES ('$username', '$password', '$email', 'doctor')";

        if (mysqli_query($connect, $insert_user)) {
            $doctor_id = mysqli_insert_id($connect);
            
            // Insert into doctors table
            $insert_doctor = "INSERT INTO doctors (ID, F_name, L_name, specialization, license_number, contact_number, email) 
                            VALUES ($doctor_id, '$f_name', '$l_name', '$specialization', '$license_number', '$contact_number', '$email')";
            
            if (mysqli_query($connect, $insert_doctor)) {
                $_SESSION['success'] = "Registration successful! Please login.";
                header("Location: login.php");
                exit();
            } else {
                // If doctor insert fails, remove the registration entry
                mysqli_query($connect, "DELETE FROM registration WHERE ID = $doctor_id");
                $error_message = "Error registering doctor: " . mysqli_error($connect);
            }
        } else {
            $error_message = "Error creating user: " . mysqli_error($connect);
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
    <link rel="icon" type="image/png" href="image/logo.png">
    <link rel="stylesheet" href="../clinic_system/css/main.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&family=Roboto&family=Noto+Sans+JP&display=swap" rel="stylesheet">
    <title>Doctor Registration - CHABS</title>
    <style>
        .registration-form {
            max-width: 800px;
            margin: 20px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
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
        .error-message {
            background-color: #fee;
            color: #e74c3c;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .logo-container {
            text-align: center;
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
    <img src="image/reg.png" alt="reg.png" class="image">
    <div class="registration-form">
        <div class="logo-container">
            <img src="image/logo.png" alt="CHABS Logo" class="logo">
        </div>
        <div class="form-header">
            <h2>Doctor Registration</h2>
        </div>

        <?php if (isset($error_message)): ?>
            <div class="error-message">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="section-title">Account Information</div>
            <div class="form-row">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
            </div>

            <div class="section-title">Personal Information</div>
            <div class="form-row">
                <div class="form-group">
                    <label for="f_name">First Name</label>
                    <input type="text" id="f_name" name="f_name" required>
                </div>
                <div class="form-group">
                    <label for="l_name">Last Name</label>
                    <input type="text" id="l_name" name="l_name" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="contact_number">Contact Number</label>
                    <input type="tel" id="contact_number" name="contact_number" required>
                </div>
            </div>

            <div class="section-title">Professional Information</div>
            <div class="form-row">
                <div class="form-group">
                    <label for="specialization">Specialization</label>
                    <input type="text" id="specialization" name="specialization" required>
                </div>
                <div class="form-group">
                    <label for="license_number">License Number</label>
                    <input type="text" id="license_number" name="license_number" required>
                </div>
            </div>

            <button type="submit" class="submit-btn">Register as Doctor</button>
        </form>

        <div class="login-link">
            Already have an account? <a href="login.php">Sign in here</a>
        </div>
    </div>

    <div class="container-div">
        <a href="dashboard.php#terms" class="condition">Terms</a> |
        <a href="dashboard.php#terms" class="condition">Privacy</a> |
        <a href="dashboard.php#reviews" class="condition">Contact Chabs</a>
    </div>
</body>
</html> 
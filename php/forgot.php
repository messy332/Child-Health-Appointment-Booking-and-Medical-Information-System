<?php
session_start();
if (isset($_SESSION['username'])) {
    // Redirect logged-in users away from this page
    header('Location: patient_dashboard.php');
    exit();
}

include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $u_name = mysqli_real_escape_string($connect, $_POST['user']);
    $email = mysqli_real_escape_string($connect, $_POST['email']);

    if (empty($u_name) || empty($email)) {
        $error = "Please fill in all fields.";
    } else {
        $query = "SELECT * FROM registration WHERE username = '$u_name' AND email = '$email'";
        $result = mysqli_query($connect, $query);

        if (mysqli_num_rows($result) > 0) {
            $_SESSION['reset_username'] = $u_name;
            $_SESSION['reset_email'] = $email;

            header('Location: n_pass.php');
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
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@300;400;500;600;700&family=Noto+Sans+JP:wght@300;400;500;600;700&family=Noto+Sans+Modi&family=Roboto:ital,wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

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

        .floating-box {
            background-color: #ffffff;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 400px;
            animation: floatIn 0.5s ease;
        }

        @keyframes floatIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .floating-box h2 {
            margin-bottom: 1rem;
            color: #333;
            text-align: center;
        }

        .floating-box label {
            display: block;
            margin-top: 1rem;
            font-weight: bold;
        }

        .floating-box input[type="text"],
        .floating-box input[type="email"] {
            width: 100%;
            padding: 10px;
            margin-top: 0.3rem;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .floating-box input[type="submit"] {
            margin-top: 1.5rem;
            padding: 10px;
            width: 100%;
            background-color: #608BC1;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .floating-box input[type="submit"]:hover {
            background-color: #4FC3F7;
        }

        .error {
            color: red;
            margin-bottom: 1rem;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="floating-box">
        <img src="image/logo.png" alt="logo.png" style="width: 80px; height: 80px; margin: 0px 0px 0px 125px">
        <h2>Password Recovery</h2>

        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <label for="user">Username</label>
            <input type="text" id="user" name="user" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <input type="submit" name="submit" value="Change Password">
        </form>
    </div>

</body>

</html>
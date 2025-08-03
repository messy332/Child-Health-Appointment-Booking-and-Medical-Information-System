<?php
session_start();
include 'connection.php';

// Check if user has gone through verification
if (!isset($_SESSION['reset_username']) || !isset($_SESSION['reset_email'])) {
    header('Location: forgot.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $n_pass = $_POST['n_pass'];
    $c_pass = $_POST['c_pass'];
    $username = $_SESSION['reset_username'];

    if (empty($n_pass) || empty($c_pass)) {
        $error = "Please fill in all fields.";
    } elseif ($n_pass !== $c_pass) {
        $error = "Passwords do not match.";
    } elseif (strlen($n_pass) < 8) {
        $error = "Password must be at least 8 characters long.";
    } else {
        // Securely hash the password
        $hashed_password = password_hash($n_pass, PASSWORD_DEFAULT);

        // Update password in the database using prepared statement
        $query = "UPDATE registration SET password = ? WHERE username = ?";
        $stmt = mysqli_prepare($connect, $query);
        mysqli_stmt_bind_param($stmt, "ss", $hashed_password, $username);
        
        if (mysqli_stmt_execute($stmt)) {
            // Clear reset session variables
            unset($_SESSION['reset_username']);
            unset($_SESSION['reset_email']);
            
            echo "<script>
                    alert('Password updated successfully.');
                    window.location.href = 'login.php';
                  </script>";
            exit();
        } else {
            $error = "Error updating password. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="logo1.png">
    <title>Change Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
        form {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 5px;
        }
        input[type="password"] {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <h2>Change Password</h2>
    <?php if (isset($error)): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form action="" method="POST">
        <label for="n_pass">New Password:</label>
        <input type="password" name="n_pass" required>
        <br><br>

        <label for="c_pass">Confirm Password:</label>
        <input type="password" name="c_pass" required>
        <br><br>

        <input type="submit" name="submit" value="Change Password">
    </form>
</body>
</html>

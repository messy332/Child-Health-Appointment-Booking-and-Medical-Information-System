<?php

session_start();

include 'connection.php';

$errors = [];
$formData = [];

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM `registration` WHERE ID = $id";
    $result = mysqli_query($connect, $sql);

    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $userName = trim($_POST['UserName']);
    $password = $_POST['password'];
    $email = trim($_POST['email']);
    $cpass = $_POST['cpass'];

    // Validate username
    if (empty($userName)) {
        $errors['username'] = "Username is required";
    }

    // Validate email
    if (empty($email)) {
        $errors['email'] = "Email is required";
    }

    // Validate password
    if (empty($password)) {
        $errors['password'] = "Password is required";
    }

    // Validate confirm password
    if (empty($cpass)) {
        $errors['cpass'] = "Please confirm your password";
    } elseif ($password !== $cpass) {
        $errors['cpass'] = "Passwords do not match";
    }

    // Save form data for repopulating the form
    $formData = [
        'username' => $userName,
        'email' => $email,
        'password' => $password
    ];

    // If no errors, proceed with update
    if (empty($errors)) {
        $sql = "UPDATE `registration` SET `username`='$userName',`password`='$password',`email`='$email' WHERE ID = $id;";
        $result = mysqli_query($connect, $sql);

        if ($result) {
            echo "<script>window.location.href='admin.php#user';</script>";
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
    <link rel="stylesheet" href="../clinic_system/css/main.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&family=Roboto&family=Noto+Sans+JP&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="image/logo.png">
    <title>Signup</title>
    <link rel="icon" type="image/png" href="image/LOGO.png">
</head>
<style rel="stylesheet">
    .errors {
        color: red;
        margin-bottom: 1rem;
        text-align: center;
    }
</style>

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
        <form action="" method="POST" class="signin">
            <input type="hidden" name="id" value="<?php echo $row['ID']; ?>">

            <?php if (isset($errors['general'])): ?>
                <div class="error-message general errors"><?php echo $errors['general']; ?></div>
            <?php endif; ?>

            <div>
                <label for="UserName">Username </label><br>
                <input type="text" name="UserName" id="UserName" class="user <?php echo isset($errors['username']) ? 'error' : ''; ?>"
                    value="<?php echo isset($formData['username']) ? htmlspecialchars($formData['username']) : $row['username']; ?>" required><br>
                <?php if (isset($errors['username'])): ?>
                    <div class="error-message errors"><?php echo $errors['username']; ?></div>
                <?php endif; ?>
            </div>

            <div>
                <label for="email">Email Address </label><br>
                <input type="email" name="email" id="email" class="email <?php echo isset($errors['email']) ? 'error' : ''; ?>"
                    value="<?php echo isset($formData['email']) ? htmlspecialchars($formData['email']) : $row['email']; ?>" required><br>
                <?php if (isset($errors['email'])): ?>
                    <div class="error-message errors"><?php echo $errors['email']; ?></div>
                <?php endif; ?>
            </div>

            <div>
                <label for="password">Password </label><br>
                <input type="password" name="password" id="password" class="passs <?php echo isset($errors['password']) ? 'error' : ''; ?>"
                    value="<?php echo isset($formData['password']) ? htmlspecialchars($formData['password']) : $row['password']; ?>" required><br>
                <?php if (isset($errors['password'])): ?>
                    <div class="error-message errors"><?php echo $errors['password']; ?></div>
                <?php endif; ?>
            </div>

            <div>
                <label for="cpass">Confirm Password </label><br>
                <input type="password" name="cpass" id="cpass" class="cpass <?php echo isset($errors['cpass']) ? 'error' : ''; ?>"
                    value="<?php echo isset($formData['password']) ? htmlspecialchars($formData['password']) : $row['password']; ?>" required><br>
                <?php if (isset($errors['cpass'])): ?>
                    <div class="error-message errors"><?php echo $errors['cpass']; ?></div>
                <?php endif; ?>
            </div>

            <br>
            <input type="submit" name="update" value="Register now" class="sub">
            <br><br><br><br>

            <div>Already Have an Account? | <a href="login.php" class="sign">Sign in</a></div>
            <br><br>
        </form>

        <div class="container-div1">
            <a href="dashboard.php#terms" class="condition1">Terms | </a>
            <a href="dashboard.php#terms" class="condition1">Privacy | </a>
            <a href="dashboard.php#reviews" class="condition1">Contact Chabs</a>
        </div>
    </div>
</body>

</html>
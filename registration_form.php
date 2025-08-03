<?php
include 'connection.php';

$errors = [];
$formData = [];

// Check if the form was submitted
if (isset($_POST['click'])) {
    $userName = trim($_POST['UserName']);
    $password = $_POST['password'];
    $email = trim($_POST['email']);
    $cpass = $_POST['cpass'];

    // Validate username
    if (empty($userName)) {
        $errors['username'] = "Username is required";
    } elseif (strlen($userName) < 3) {
        $errors['username'] = "Username must be at least 3 characters";
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $userName)) {
        $errors['username'] = "Username can only contain letters, numbers and underscore";
    }

    // Validate email
    if (empty($email)) {
        $errors['email'] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email address";
    } else {
        // Check if email already exists
        $checkEmail = mysqli_query($connect, "SELECT * FROM registration WHERE email = '$email'");
        if (mysqli_num_rows($checkEmail) > 0) {
            $errors['email'] = "This email is already registered";
        }
    }

    // Validate password
    if (empty($password)) {
        $errors['password'] = "Password is required";
    } elseif (strlen($password) < 8) {
        $errors['password'] = "Password must be at least 8 characters";
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/', $password)) {
        $errors['password'] = "Password must contain at least one uppercase letter, one lowercase letter, and one number";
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
        'email' => $email
    ];

    // If no errors, proceed with registration
    if (empty($errors)) {
        // Hash the password for security
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO `registration` (`username`, `password`, `email`) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($connect, $sql);
        mysqli_stmt_bind_param($stmt, "sss", $userName, $hashedPassword, $email);
        
        if (mysqli_stmt_execute($stmt)) {
            // Set session variables if needed
            $_SESSION['registration_success'] = true;
            $_SESSION['username'] = $userName;
            
            // Redirect to patient info page
            header("Location: patient_info.php");
            exit();
        } else {
            $errors['general'] = "Registration failed. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../clinic_system/css/main.css">
    <link rel="stylesheet" href="../clinic_system/css/validation.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&family=Roboto&family=Noto+Sans+JP&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="image/logo.png">
    <title>Signup - CHABS</title>
    <link rel="icon" type="image/png" href="image/LOGO.png">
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
            <p id="show" onclick="toggleFeatures()">▼</p>
        </div>

        <div class="head4" id="show1" style="display: none;">
            <p>&check;Book child health appointments<br>
                &check;View doctor's prescriptions<br>
                &check;Access medical history<br>
                &check;Receive health tips & reminders</p>
        </div>
    </aside>
    </div>
    <img src="image/footer.jpg" alt="footer.jpg" class="footer">
    <div>
        <img src="image/logo.png" alt="logo.png" class="logo1">
        <div class="head7">
            <p>Sign up to CHABS</p>
        </div>
        <form action="registration_form.php" method="POST" class="signin" id="registrationForm" novalidate>
            <div class="form-group">
                <label for="UserName">Username </label>
                <input type="text" name="UserName" id="UserName" class="form-control <?php echo isset($errors['username']) ? 'error' : ''; ?>" 
                       value="<?php echo isset($formData['username']) ? htmlspecialchars($formData['username']) : ''; ?>">
                <i class="fas fa-check-circle validation-icon success"></i>
                <i class="fas fa-exclamation-circle validation-icon error"></i>
                <?php if (isset($errors['username'])): ?>
                    <div class="error-message show"><?php echo $errors['username']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email Address </label>
                <input type="email" name="email" id="email" class="form-control <?php echo isset($errors['email']) ? 'error' : ''; ?>"
                       value="<?php echo isset($formData['email']) ? htmlspecialchars($formData['email']) : ''; ?>">
                <i class="fas fa-check-circle validation-icon success"></i>
                <i class="fas fa-exclamation-circle validation-icon error"></i>
                <?php if (isset($errors['email'])): ?>
                    <div class="error-message show"><?php echo $errors['email']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password">Password </label>
                <input type="password" name="password" id="password" class="form-control <?php echo isset($errors['password']) ? 'error' : ''; ?>">
                <i class="fas fa-check-circle validation-icon success"></i>
                <i class="fas fa-exclamation-circle validation-icon error"></i>
                <div class="password-strength"></div>
                <?php if (isset($errors['password'])): ?>
                    <div class="error-message show"><?php echo $errors['password']; ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="cpass">Confirm Password </label>
                <input type="password" name="cpass" id="cpass" class="form-control <?php echo isset($errors['cpass']) ? 'error' : ''; ?>">
                <i class="fas fa-check-circle validation-icon success"></i>
                <i class="fas fa-exclamation-circle validation-icon error"></i>
                <?php if (isset($errors['cpass'])): ?>
                    <div class="error-message show"><?php echo $errors['cpass']; ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" name="click" class="sub">Register now</button>

            <div class="signin-link">
                Already Have an Account? | <a href="login.php" class="sign">Sign in</a>
            </div>
        </form>

        <div class="container-div1">
            <a href="dashboard.php#terms" class="condition1">Terms</a> |
            <a href="dashboard.php#terms" class="condition1">Privacy</a> |
            <a href="dashboard.php#reviews" class="condition1">Contact Chabs</a>
        </div>
    </div>

    <script>
    function toggleFeatures() {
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

    // Real-time form validation
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('registrationForm');
        const username = document.getElementById('UserName');
        const email = document.getElementById('email');
        const password = document.getElementById('password');
        const cpass = document.getElementById('cpass');

        function showError(input, message) {
            const formGroup = input.parentElement;
            const errorDisplay = formGroup.querySelector('.error-message');
            input.classList.add('error');
            input.classList.remove('success');
            if (errorDisplay) {
                errorDisplay.textContent = message;
                errorDisplay.classList.add('show');
            }
        }

        function showSuccess(input) {
            const formGroup = input.parentElement;
            const errorDisplay = formGroup.querySelector('.error-message');
            input.classList.remove('error');
            input.classList.add('success');
            if (errorDisplay) {
                errorDisplay.classList.remove('show');
            }
        }

        function checkPasswordStrength(password) {
            const strengthBar = document.querySelector('.password-strength');
            const strongRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
            const mediumRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{8,}$/;

            if (strongRegex.test(password)) {
                strengthBar.className = 'password-strength strong';
            } else if (mediumRegex.test(password)) {
                strengthBar.className = 'password-strength medium';
            } else if (password.length >= 8) {
                strengthBar.className = 'password-strength weak';
            } else {
                strengthBar.className = 'password-strength';
            }
        }

        // Real-time validation
        username.addEventListener('input', function() {
            if (username.value.trim() === '') {
                showError(username, 'Username is required');
            } else if (username.value.length < 3) {
                showError(username, 'Username must be at least 3 characters');
            } else if (!/^[a-zA-Z0-9_]+$/.test(username.value)) {
                showError(username, 'Username can only contain letters, numbers and underscore');
            } else {
                showSuccess(username);
            }
        });

        email.addEventListener('input', function() {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email.value.trim() === '') {
                showError(email, 'Email is required');
            } else if (!emailRegex.test(email.value)) {
                showError(email, 'Please enter a valid email address');
            } else {
                showSuccess(email);
            }
        });

        password.addEventListener('input', function() {
            if (password.value === '') {
                showError(password, 'Password is required');
            } else if (password.value.length < 8) {
                showError(password, 'Password must be at least 8 characters');
            } else if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/.test(password.value)) {
                showError(password, 'Password must contain at least one uppercase letter, one lowercase letter, and one number');
            } else {
                showSuccess(password);
            }
            checkPasswordStrength(password.value);
        });

        cpass.addEventListener('input', function() {
            if (cpass.value === '') {
                showError(cpass, 'Please confirm your password');
            } else if (cpass.value !== password.value) {
                showError(cpass, 'Passwords do not match');
            } else {
                showSuccess(cpass);
            }
        });

        // Form submission
        form.addEventListener('submit', function(e) {
            let hasError = false;
            
            if (username.value.trim() === '') {
                showError(username, 'Username is required');
                hasError = true;
            }
            
            if (email.value.trim() === '') {
                showError(email, 'Email is required');
                hasError = true;
            }
            
            if (password.value === '') {
                showError(password, 'Password is required');
                hasError = true;
            }
            
            if (cpass.value === '') {
                showError(cpass, 'Please confirm your password');
                hasError = true;
            }
            
            if (hasError) {
                e.preventDefault();
            }
        });
    });
    </script>
</body>

</html>
<?php
include 'connection.php';

// Check if the form was submitted
if (isset($_POST['click'])) {
    $userName = $_POST['UserName'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $cpass = $_POST['cpass'];

    if ($password == $cpass) {
        $sql = "INSERT INTO `registration` (`username`, `password`, `email`) VALUES ('$userName', '$password', '$email')";
        $result = mysqli_query($connect, $sql);

        if ($result) {
            echo "<script>window.location.href='patient_info.php';</script>";
        } else {
            die("Error: " . mysqli_error($connect));
        }
        mysqli_close($connect); // Close the connection
    } else {
        echo "<script>alert('The password you inputed did not match!');
         window.location.href = 'registration_form.php';</script>";
    }
}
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
                &check;View doctor’s prescriptions<br>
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
                <input type="text" name="UserName" id="UserName" required class="user"><br>
            </div>

            <div>
                <label for="password">Password </label><br>
                <input type="password" name="password" id="password" required class="passs"><br>
            </div>

            <div>
                <label for="password">Confirm Password </label><br>
                <input type="password" name="cpass" id="password" required class="cpass"><br>
            </div>

            <div>
                <label for="email">Email Address </label><br>
                <input type="email" name="email" id="email" required class="email"><br><br>
            </div>
            <input type="submit" name="click" value="Register now" class="sub">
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
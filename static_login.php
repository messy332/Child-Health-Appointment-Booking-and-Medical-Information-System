<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="" method="POST">
        <label for="user">UserName: </label>
        <input type="text" name="u_name" placeholder="What is your username?" required>
        <br><br>

        <label for="pass">Password: </label>
        <input type="password" name="pass" placeholder="What is password?" required>
        <br><br>

        <input type="submit" name="login_me" value="Login Me!">
    </form>
</body>
</html>

<?php
if (isset($_POST['login_me'])) {
    $user = 'parminder';
    $pass = '1234';

    $u_name = $_POST['u_name'];
    $p_pass = $_POST['pass'];

    if ($u_name === $user && $p_pass === $pass) {
        if (isset($_SESSION['session_user'])) {
            header('Location: user_dashboard.php');
            exit();
        }
        $_SESSION['session_user'] = $user;
        header('location:user_dashboard.php'); // Redirect to dashboard after login
    } else {
        echo 'Invalid username and password';
    }
}
?>

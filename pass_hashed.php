<?php
include 'connection.php';

// Check if the form was submitted
if (isset($_POST['click'])) {
    // Prevent SQL injection
    $userName = $_POST['UserName'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hashing password
    $email = $_POST['email'];
    $cpass=$_POST['cpass'];
    
    if($password == $cpass){
        $sql = "INSERT INTO `registration` (`username`, `password`, `email`) VALUES ('$userName', '$password', '$email')";
        $result = mysqli_query($connect, $sql);
    }

    if ($result) {
        echo "<script>window.location.href='patient_info.php';</script>";
    } else {
        die("Error: " . mysqli_error($connect));
        mysqli_close($connect); // Close the connection
    }
}
?>
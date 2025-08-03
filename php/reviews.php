<?php
include 'connection.php';

if (isset($_POST['reviews'])) {
    $name = mysqli_real_escape_string($connect, $_POST['name']);
    $age = mysqli_real_escape_string($connect, $_POST['age']);
    $rate = mysqli_real_escape_string($connect, $_POST['rate']);
    $feedback = mysqli_real_escape_string($connect, $_POST['feedback']);

    $sql = "INSERT INTO `reviews`(`name`, `age`, `rate`, `feedback`) VALUES ('$name','$age',' $rate','$feedback')";
    $result = mysqli_query($connect, $sql);

    if ($result) {
        header('Location: patient_dashboard.php');
        exit();
    } else {
        die("Connection Failed: " . mysqli_connect_error());
    }
}
mysqli_close($connect);

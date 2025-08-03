<?php
include 'connection.php';

if (isset($_POST['reviews'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $rate = $_POST['rate'];
    $feedback = $_POST['feedback'];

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

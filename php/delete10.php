<?php
include 'connection.php';

if (isset($_GET['id_delete'])) {
    $id = $_GET['id_delete'];

    $sql = "DELETE FROM `prescriptions` WHERE id = $id";
    $result = mysqli_query($connect, $sql);

    if ($result) {
        header('location: doctor_dashboard.php#prescription');
        exit();
    } else {
        die("Connection Failed: " . mysqli_connect_error());
    }
}

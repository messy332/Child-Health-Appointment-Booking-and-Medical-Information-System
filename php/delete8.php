<?php

include 'connection.php';

if (isset($_GET['id_delete'])) {
    $id = $_GET['id_delete'];

    $sql = "DELETE FROM `doctor_registration` WHERE ID = $id";
    $result = mysqli_query($connect, $sql);
}
if ($result) {
    header('location: admin.php#doctor');
    exit();
} else {
    die("Connection Failed: " . mysqli_connect_error());
}

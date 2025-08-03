<?php
include 'connection.php';

if (isset($_GET['id_reject']) && !empty($_GET['id_reject'])) {
    $id = $_GET['id_reject'];
} else {
    die("Error: No ID provided.");
}

$sql = "SELECT * FROM `appointments_details` WHERE ID = $id"; 
$result = mysqli_query($connect, $sql);

// Check if a record is found
if ($row = mysqli_fetch_assoc($result)) {
    echo "Appointment found!";
} else {
    die("Record not Found");
}

$sql = "UPDATE `appointments_details` SET status = 'REJECTED' WHERE ID = $id";-
$result = mysqli_query($connect, $sql);

// Check if the update was successful
if ($result) {
    header("Location: doctor_dashboard.php#appointment");
    exit(); 
} else {
    die("Error updating record: " . mysqli_error($connect)); 
}

mysqli_close($connect);
?>

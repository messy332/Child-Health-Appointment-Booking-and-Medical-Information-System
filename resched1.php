<?php
include 'connection.php';

if (isset($_GET['id_sched'])) {
    $id = $_GET['id_sched'];
} else {
    die("Connection Failed: ".mysqli_connect_error());
}

// Check if ID exists in the database
$sql = "SELECT * FROM `appointments_details` WHERE ID = $id"; 
$result = mysqli_query($connect, $sql);

// Check if a record is found
if ($row = mysqli_fetch_assoc($result)) {
    echo "Appointment found!"; 
} else {
    die("Record not Found");
}

$sql = "UPDATE `appointments_details` SET status = 'RESCHEDULE' WHERE ID = $id";-
$result = mysqli_query($connect, $sql);

if ($result) {
    header("Location: doctor_dashboard.php#appointment");
    exit(); 
} else {
    die("Error updating record: " . mysqli_error($connect)); 
}

mysqli_close($connect);
?>

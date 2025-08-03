<?php
include 'connection.php';

// Check if ID is provided in the URL
if (isset($_GET['ID']) && !empty($_GET['ID'])) {
    $id = $_GET['ID'];
} else {
    die("Error: No ID provided.");
}

$sql = "SELECT * FROM `appointments_details` WHERE ID = $id";
$result = mysqli_query($connect, $sql);

// Check if a record is found
if ($row = mysqli_fetch_assoc($result)) {
    echo "DEBUG: Appointment found!"; // If the record exists
} else {
    die("Record not Found");
}

// Update the appointment status to 'APPROVED'
$sql = "UPDATE `appointments_details` 
        SET status = 'APPROVED - https://meet.google.com/bcb-ywzf-wcc' 
        WHERE ID = $id";

$result = mysqli_query($connect, $sql);

// Check if the update was successful
if ($result) {
    header("Location: doctor_dashboard.php#appointment");
    exit();
} else {
    die("Error updating record: " . mysqli_error($connect));
}
mysqli_close($connect);

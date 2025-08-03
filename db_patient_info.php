<?php
include 'connection.php';

if (isset($_POST['con'])) {
    $email = $_POST['email']; 

    // Check if user exists in registration table
    $sql = "SELECT ID FROM registration WHERE email = '$email'";
    $query = mysqli_query($connect, $sql);

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        $user_id = $row['ID']; // Get the registered user's ID
    } else {
        // If user is not registered, show an error message and prevent the insertion
        echo "<script>alert('User is not registered. Please register before submitting patient information.');</script>";
        exit(); // Stop the script execution if the user is not registered
    }

    // Sanitize inputs to prevent SQL injection
    $fname = mysqli_real_escape_string($connect, $_POST['fname']);
    $lname = mysqli_real_escape_string($connect, $_POST['lname']);
    $age = mysqli_real_escape_string($connect, $_POST['age']);
    $sex = mysqli_real_escape_string($connect, $_POST['sex']);
    $date = mysqli_real_escape_string($connect, $_POST['date']);
    $add = mysqli_real_escape_string($connect, $_POST['add']);
    $num = mysqli_real_escape_string($connect, $_POST['num']);

    // Insert query (only if user_id is valid)
    $sql = "INSERT INTO patient_information (`ID`, `F_name`, `L_name`, `Age`, `Sex`, `Date_Birth`, `Address`, `Contact_Number`, `Email`) 
            VALUES ($user_id, '$fname', '$lname', '$age', '$sex', '$date', '$add', '$num', '$email')";

    if (mysqli_query($connect, $sql)) {
        echo "<script>window.location.href='appointment.php';</script>";
    } else {
        echo "Error: " . mysqli_error($connect);
    }
}

?>

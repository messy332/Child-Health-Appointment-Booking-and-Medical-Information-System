<?php
include 'connection.php';

if (isset($_POST['con'])) {
    $email = $_POST['email'];

    // Check if user exists in registration table
    $sql = "SELECT ID, username FROM registration WHERE email = '$email'";
    $query = mysqli_query($connect, $sql);

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        $user_id = $row['ID'];
        $_SESSION['username'] = $row['username']; // Set username in session
    } else {
        echo "<script>
            alert('User is not registered. Please register before submitting patient information.');
            window.location.href = 'registration_form.php';
            </script>";
        exit();
    }

    // Sanitize inputs
    $fname = mysqli_real_escape_string($connect, $_POST['fname']);
    $lname = mysqli_real_escape_string($connect, $_POST['lname']);
    $age = mysqli_real_escape_string($connect, $_POST['age']);
    $sex = mysqli_real_escape_string($connect, $_POST['sex']);
    $date = mysqli_real_escape_string($connect, $_POST['date']);
    $add = mysqli_real_escape_string($connect, $_POST['add']);
    $num = mysqli_real_escape_string($connect, $_POST['num']);

    // Check if email already exists in patient_information
    $check_sql = "SELECT * FROM patient_information WHERE Email = '$email'";
    $check_query = mysqli_query($connect, $check_sql);

    if (mysqli_num_rows($check_query) > 0) {
        echo "<script>
            alert('This email is already registered with patient information.');
            window.location.href = 'patient_info.php';
            </script>";
        exit();
    }

    // Insert into patient_information
    $insert_sql = "INSERT INTO patient_information (`ID`, `F_name`, `L_name`, `Age`, `Sex`, `Date_Birth`, `Address`, `Contact_Number`, `Email`) 
                   VALUES ('$user_id', '$fname', '$lname', '$age', '$sex', '$date', '$add', '$num', '$email')";

    if (mysqli_query($connect, $insert_sql)) {
        $_SESSION['patient_info_complete'] = true;
        header('Location: appointment.php');
        exit();
    } else {
        echo "<script>
            alert('Error saving data: " . mysqli_error($connect) . "');
            window.location.href = 'patient_info.php';
            </script>";
    }
}

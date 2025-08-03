<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'clinic management system'; // Fixed database name format

$connect = mysqli_connect($host, $user, $pass, $db);

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['con'])) {
    $email = $_POST['email']; 

    // Check if user exists in registration table
    $sql = "SELECT ID FROM registration WHERE email = '$email'";
    $query = mysqli_query($connect, $sql);

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        $user_id = $row['ID']; // Get the registered user's ID
    } else {
        $user_id = "NULL"; // If not registered, allow NULL
    }

    // Insert into patient_information
    $fname = mysqli_real_escape_string($connect, $_POST['fname']);
    $lname = mysqli_real_escape_string($connect, $_POST['lname']);
    $age = mysqli_real_escape_string($connect, $_POST['age']);
    $sex = mysqli_real_escape_string($connect, $_POST['sex']);
    $date = mysqli_real_escape_string($connect, $_POST['date']);
    $add = mysqli_real_escape_string($connect, $_POST['add']);
    $num = mysqli_real_escape_string($connect, $_POST['num']);

    // Insert query (with or without user_id)
    $sql = "INSERT INTO patient_information (`ID`, `F_name`, `L_name`, `Age`, `Sex`, `Date_Birth`, `Address`, `Contact_Number`, `Email`) 
            VALUES ($user_id, '$fname', '$lname', '$age', '$sex', '$date', '$add', '$num', '$email')";

    if (mysqli_query($connect, $sql)) {
        echo "<script>window.location.href='appointment.php';</script>";
    } else {
        echo "Error: " . mysqli_error($connect);
    }
}

?>

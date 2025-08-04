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
    $sql = "SELECT ID FROM doctor_signup WHERE email = '$email'";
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
    $spec = mysqli_real_escape_string($connect, $_POST['spec']);
    $sex = mysqli_real_escape_string($connect, $_POST['sex']);
    $age = mysqli_real_escape_string($connect, $_POST['age']);
    $num = mysqli_real_escape_string($connect, $_POST['num']);
    $email = mysqli_real_escape_string($connect, $_POST['email']);

    // Insert query (with or without user_id)

    $sql="INSERT INTO `doctor_information`(`ID`, `fname`, `lname`, `specialty`, `sex`, `age`, `contact_num`, `email`) 
    VALUES ('$user_id','$fname','$lname','$spec','$sex','$age','$num','$email')";
    
    if (mysqli_query($connect, $sql)) {
        echo "<script>window.location.href='doctor_dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($connect);
    }
}

?>

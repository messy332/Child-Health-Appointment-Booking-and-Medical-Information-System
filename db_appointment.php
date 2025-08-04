<?php
$local= 'localhost';
$user= 'root';
$pass= '';
$db= 'clinic management system';    

$connect= mysqli_connect($local, $user, $pass, $db);

if(!$connect){
    die("Connection failed: ". mysqli_connect_error());
}   

if (isset($_POST['continue'])) {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $doc = $_POST['docname'];
    $type = $_POST['type'];
    $com = $_POST['complaints'];
    $syp = $_POST['symptoms'];
    $email = $_POST['email']; // Assuming user provides email

    // Step 1: Get Patient ID from `patient_information`
    $sql = "SELECT ID FROM patient_information WHERE Email = '$email'";
    $result = mysqli_query($connect, $sql);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $patient_id = $row['ID'];

        // Step 2: Insert appointment with Patient_ID
        $sql="INSERT INTO `appointments_details`(`ID`, `date`, `time`,`doctor_name`, `type`, `complaints`, `symptoms`)
              VALUES ('$patient_id', '$date', '$time', '$doc','$type', '$com', '$syp')";
              
        $data = mysqli_prepare($connect, $sql);
        if (mysqli_stmt_execute($data)) {
            echo "<script>alert('We will notify you soon!');</script>";
            echo "<script>window.location.href = 'user_dashboard.php';</script>";
        } else {
            echo "Error: " . mysqli_error($connect);
        }
    } else {
        echo "Patient not found. Please register first.";
    }
}

<?php
$host='localhost';
$user='root';
$pass='';
$db='clinic management system';

$connect=mysqli_connect($host, $user, $pass, $db);

if(!$connect){
    die("Connection failed: ". mysqli_connect_error());
}

if(isset($_POST['con'])){
    $fname=$_POST['fname'];
    $lname=$_POST['lname'];
    $age=$_POST['age'];
    $sex=$_POST['sex'];
    $date=$_POST['date'];
    $add=$_POST['add'];
    $num=$_POST['num'];
    $email=$_POST['email'];

    $sql="SELECT * FROM `patient_information` WHERE  Email = '$email'";
    $query= mysqli_query($connect, $sql);

    if(mysqli_num_rows($query)>0){
        echo "Email address Already exist!";
    }else{
        $sql="INSERT INTO `patient_information`(`F_name`, `L_name`, `Age`, `Sex`, `Date_Birth`, `Address`, `Contact_Number`, `Email`) VALUES ('$fname','$lname','$age','$sex','$date','$add','$num','$email')";
        $data = mysqli_prepare($connect, $sql);
        if (mysqli_stmt_execute($data)) {
            echo "<script>window.location.href='appointment.php';</script>";
        } else {
            echo "Error: " . mysqli_error($connect);
        }
    }
}
?>
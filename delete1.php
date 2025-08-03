<?php
$local='localhost';
$user='root';
$pass='';
$db='clinic management system';

$connect=mysqli_connect($local, $user, $pass, $db);

if(!$connect){
    die("Failed Connection: ".mysqli_connect_error());
}

if(isset($_GET['id_delete'])){
    $id=$_GET['id_delete'];
    $sql="DELETE FROM `appointments_details` WHERE id='$id'";
    $result=mysqli_query($connect, $sql);

    if($result){
        header('location:admin.php#appointment');
        exit();
    }

}
?>
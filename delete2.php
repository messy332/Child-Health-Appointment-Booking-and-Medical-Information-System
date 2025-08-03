<?php
include 'connection.php';

if(isset($_GET['id_delete'])){
    $id=$_GET['id_delete'];

    $sql="DELETE FROM `complaints` WHERE ID =$id";
    $result=mysqli_query($connect, $sql);

    if($result){
        header('location: admin.php#complaints');
        exit();
    }
}
?>
<?php
$local= "localhost";
$uname= "root";
$pass= "";
$db= "clinic management system";

$connect = mysqli_connect($local, $uname, $pass, $db);
if(!$connect){
    die ("Connection Failed: " . mysqli_connect_error());
}
?>
<?php
$local = 'localhost';
$user = 'root';
$pass = '';
$db = 'clinic management system';

$connect = mysqli_connect($local, $user, $pass, $db);

if (!$connect) {
    die("Connection Failed: " . mysqli_connect_error());
}

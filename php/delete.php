<?php
$local = 'localhost';
$user = 'root';
$pass = '';
$db = 'clinic management system';

$connect = mysqli_connect($local, $user, $pass, $db);

// Set MySQLi to throw exceptions on error
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!$connect) {
    die("Failed Connection: " . mysqli_connect_error());
}

if (isset($_GET['id_delete'])) {
    $id = $_GET['id_delete'];
    $sql = "DELETE FROM `patient_information` WHERE id='$id'";

    try {
        $result = mysqli_query($connect, $sql);

        if ($result) {
            header('Location: admin.php#patient');
            exit();
        }

    } catch (mysqli_sql_exception $e) {
        // Escape error message for safe JavaScript alert
        $errorMessage = addslashes($e->getMessage());

        echo "<script>
            alert('Fatal error: $errorMessage');
            window.location.href = 'admin.php#patient';
        </script>";
        exit();
    }
}
?>

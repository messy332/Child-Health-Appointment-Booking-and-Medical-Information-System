<?php
include 'connection.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (isset($_GET['id_delete'])) {
    $id = $_GET['id_delete'];
    $sql = "DELETE FROM `doctor_details` WHERE ID = $id";
    try {
        $result = mysqli_query($connect, $sql);

        if ($result) {
            header('Location: admin.php#doctor');
            exit();
        }

    } catch (mysqli_sql_exception $e) {
        // Escape error message for safe JavaScript alert
        $errorMessage = addslashes($e->getMessage());

        echo "<script>
            alert('Fatal error: $errorMessage');
            window.location.href = 'admin.php#doctor';
        </script>";
        exit();
    }
}
?>

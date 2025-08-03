<?php
include 'connection.php';

if (isset($_GET['id_delete'])) {
    $id = $_GET['id_delete'];

    // Error catch...
    try {
        $sql = "DELETE FROM `registration` WHERE ID = $id";
        $result = mysqli_query($connect, $sql);

        if ($result) {
            header('Location: admin.php#user');
            exit();
        } else {
            throw new Exception("Delete failed.");
        }
    } catch (Exception $e) {
        echo "<script>alert('Delete failed due to related patient data.'); window.location.href='admin.php#user';</script>";
    }
} else {
    echo "<script>alert('No ID provided.'); window.location.href='admin.php#user';</script>";
}
?>

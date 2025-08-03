<?php
include 'connection.php';

if (isset($_GET['pres_id'])) {
    $id = $_GET['pres_id']; // Corrected GET parameter name

    // Fetch appointment details
    $sql = "SELECT * FROM `appointments_details` WHERE ID = '$id'";
    $result = mysqli_query($connect, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        $prescription = $row['prescription']; 
    } else {
        die("No record found.");
    }
} else {
    die("Invalid request.");
}

// Handle form submission
if (isset($_POST['update'])) {
    $new_prescription = mysqli_real_escape_string($connect, $_POST['pres']);

    $update_sql = "UPDATE `appointments_details` SET `prescription` = '$new_prescription' WHERE ID = '$id'";
    $update_result = mysqli_query($connect, $update_sql);

    if ($update_result) {
        echo "<script>alert('Prescription updated successfully!');</script>";
        echo "<script>window.location.href='doctor_dashboard.php';</script>";
        exit();
    } else {
        die("Error updating record: " . mysqli_error($connect));
    }
}

mysqli_close($connect);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Prescription</title>
</head>
<body>

    <h2>Update Prescription</h2>

    <form method="POST">
        <label for="pres">Prescription:</label><br>
        <input type="text" id="pres" name="pres" value="<?php echo htmlspecialchars($prescription); ?>" required><br><br>
        <button type="submit" name="update">Update Prescription</button>
    </form>

</body>
</html>

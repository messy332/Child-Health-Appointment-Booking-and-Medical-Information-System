<?php
include 'connection.php';

// Check if ID is provided in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT `date`, `time`, `type`, `status` FROM `appointments_details` WHERE ID = $id";
    $result=mysqli_query($connect, $sql);

    $row=mysqli_fetch_assoc($result);
}


if (isset($_POST['update'])) {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $type = $_POST['type'];
    $sat = $_POST['status'];

    $sql = "UPDATE `appointments_details` 
            SET `date`='$date', `time`='$time', `type`='$type', `status`='$sat'
            WHERE ID=$id";

    $data = mysqli_query($connect, $sql);

    if ($data) {
        header('location:admin.php#appointment');
        exit();
    } else {
        die("Connection Failed: ".mysqli_connect_error());
    }
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Appointment</title>
</head>
<body>

<h2>Edit Appointment</h2>
<form method="POST">
    <label>Date</label>
    <input type="Date" name='date' value="<?php echo $row ['date']; ?>" required>
    <br><br>
    
    <label>Time: </label>
<input type="time" name='time' value="<?php echo substr($row['time'], 0, 5); ?>" required>
    <br><br>

    <label>Type:</label>
    <input type="text" name="type"  value="<?php echo $row ['type']; ?>" required><br>

    <label>Status:</label>
    <input type="text" name="status"  value="<?php echo $row ['status']; ?>" required><br>

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>

<?php
mysqli_close($connect);
?>

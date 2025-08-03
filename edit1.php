<?php
$local = 'localhost';
$user = 'root';
$pass = '';
$db = 'clinic management system';

// Connect to database
$connect = mysqli_connect($local, $user, $pass, $db);

if (!$connect) {
    die("Failed Connection: " . mysqli_connect_error());
}

// Check if ID is provided in the URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($connect, $_GET['id']);

    // Fetch record from the database
    $sql = "SELECT * FROM `appointments_details` WHERE id = ?";
    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // database column names
    if ($row = mysqli_fetch_assoc($result)) {
        $date = $row['date'];
        $time = date('H:i', strtotime($row['time']));
        $type = $row['type'];
        $complaints = $row['complaints'];
        $symptoms = $row['symptoms'];
        $status = $row['status'];
        $prescription = $row['prescription'];
    } else {
        die("Record not found.");
    }
}

// Check if form is submitted
if (isset($_POST['update'])) {
    $date = mysqli_real_escape_string($connect, $_POST['date']);
    $time = mysqli_real_escape_string($connect, $_POST['time']);
    $type = mysqli_real_escape_string($connect, $_POST['type']);
    $complaints = mysqli_real_escape_string($connect, $_POST['complaints']);
    $symptoms = mysqli_real_escape_string($connect, $_POST['symptoms']);
    $status = mysqli_real_escape_string($connect, $_POST['status']);
    $prescription = mysqli_real_escape_string($connect, $_POST['prescription']);

    // Update query using prepared statement
    $sql = "UPDATE `appointments_details` SET 
            date=?, 
            time=?, 
            type=?, 
            complaints=?, 
            symptoms=?, 
            status=?, 
            prescription=? 
            WHERE id=?";
    
    $stmt = mysqli_prepare($connect, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssi", $date, $time, $type, $complaints, $symptoms, $status, $prescription, $id);
    $result = mysqli_stmt_execute($stmt);

    if ($result) {
        header("Location: Admin.dashboard.php");
        exit();
    } else {
        die("Error updating record: " . mysqli_error($connect));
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
    <input type="Date" name='date' value="<?php echo htmlspecialchars($date); ?>" required>
    <br><br>
    
    <label>Time: </label>
    <input type="time" name='time' value="<?php echo htmlspecialchars($time); ?>" step="60" required>
    <br><br>

    <label>Type:</label>
    <input type="text" name="type" value="<?php echo htmlspecialchars($type); ?>" required><br>

    <label>Complaints:</label>
    <input type="text" name="complaints" value="<?php echo htmlspecialchars($complaints); ?>" required><br>

    <label>Symptoms:</label>
    <input type="text" name="symptoms" value="<?php echo htmlspecialchars($symptoms); ?>" required><br>

    <label>Status:</label>
    <input type="text" name="status" value="<?php echo htmlspecialchars($status); ?>" required><br>

    <label>Prescription:</label>
    <input type="text" name="prescription" value="<?php echo htmlspecialchars($prescription); ?>" required><br>
    <button type="submit" name="update">Update</button>
</form>

</body>
</html>

<?php
mysqli_close($connect);
?>

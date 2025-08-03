<?php
include 'connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM `prescriptions` WHERE id =$id";
    $result = mysqli_query($connect, $sql);

    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $medicine_name = $_POST['medicine_name'];
    $dosage = $_POST['dosage'];
    $frequency = $_POST['frequency'];
    $duration = $_POST['duration'];
    $instructions = $_POST['instructions'];

    $sql = "UPDATE `prescriptions` SET `id`=' $id',`medicine_name`='$medicine_name',`dosage`='$dosage',`frequency`='$frequency',`duration`='$duration',`instructions`='$instructions' WHERE id =$id";
    $result = mysqli_query($connect, $sql);
    if ($result) {
        header('location:doctor_dashboard.php#prescription');
        exit();
    } else {
        die("Connection Failed: " . mysqli_connect_error());
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST">
        <label>Medicine:</label>
        <input type="text" name='medicine_name' value="<?php echo $row['medicine_name']; ?>" required>
        <br><br>

        <label>Dosage:</label>
        <input type="text" name="dosage" value="<?php echo $row['dosage']; ?>" required><br>

        <label>Frequency:</label>
        <input type="text" name="frequency" value="<?php echo $row['frequency']; ?>" required><br>


        <label>Duration: </label>
        <input type="text" name='duration' value="<?php echo $row['duration']; ?>" required>
        <br><br>


        <label>Instructions: </label>
        <input type="text" name='instructions' value="<?php echo $row['instructions']; ?>" required>
        <br><br>

        <button type="submit" name="update">Update</button>
    </form>
</body>

</html>
<?php

session_start();
include 'connection.php';

// Check if ID is provided in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT `date`, `time`, `type`, `status` FROM `appointments_details` WHERE ID = $id";
    $result = mysqli_query($connect, $sql);

    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $type = $_POST['type'];
    $sat = $_POST['status'];

    if (ctype_lower(substr($type, 0, 1))) {
        $error = "The First Character must be a Capital Letter.";
    } elseif (ctype_lower($sat)) {
        $error = "All letters must not be lowercase.";
    } else {
        $sql = "UPDATE `appointments_details` 
        SET `date`='$date', `time`='$time', `type`='$type', `status`='$sat'
        WHERE ID=$id";

        $data = mysqli_query($connect, $sql);

        if ($data) {
            header('location:admin.php#appointment');
            exit();
        } else {
            die("Connection Failed: " . mysqli_connect_error());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Appointment</title>
    <link rel="icon" type="image/png" href="image/logo.png">
    <link rel="stylesheet" href="css/patient_info.css" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
                url('image/clinic.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .error {
            color: red;
            margin-bottom: 1rem;
            text-align: center;
        }

        .floating-window {
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2rem;
            width: 90%;
            max-width: 500px;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #222;
        }

        label {
            display: block;
            margin-top: 1rem;
            font-weight: 600;
        }

        input[type="date"],
        input[type="time"],
        input[type="text"] {
            width: 100%;
            padding: 0.6rem;
            margin-top: 0.5rem;
            border: none;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.9);
        }

        button {
            width: 100%;
            padding: 0.75rem;
            margin-top: 1.5rem;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="floating-window">
        <form method="POST">
            <h2>Edit Appointment</h2>

            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <label for="date">Date</label>
            <input type="date" name="date" value="<?php echo $row['date']; ?>" required>

            <label for="time">Time</label>
            <input type="time" name="time" value="<?php echo substr($row['time'], 0, 5); ?>" required>

            <label for="type">Type</label>
            <input type="text" name="type" value="<?php echo $row['type']; ?>" required>

            <label for="status">Status</label>
            <input type="text" name="status" value="<?php echo $row['status']; ?>" required>

            <button type="submit" name="update">Update</button>

        </form>
    </div>
</body>

</html>

<?php
mysqli_close($connect);
?>
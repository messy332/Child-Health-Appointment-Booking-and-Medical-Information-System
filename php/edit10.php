<?php
session_start();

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
    if (
        ctype_lower(substr($medicine_name, 0, 1)) ||
        ctype_lower(substr($instructions, 0, 1))
    ) {
        $error = "The First Character it must be Capital Letter.";
    } else {
        $sql = "UPDATE `prescriptions` SET 
        `medicine_name`='$medicine_name',
        `dosage`='$dosage',
        `frequency`='$frequency',
        `duration`='$duration',
        `instructions`='$instructions' 
        WHERE id =$id";

        $result = mysqli_query($connect, $sql);

        if ($result) {
            header('location:doctor_dashboard.php#prescription');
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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Prescription</title>
    <link rel="icon" type="image/png" href="image/logo.png">
    <style>
        * {
            box-sizing: border-box;
        }

        .error {
            color: red;
            margin-bottom: 1rem;
            text-align: center;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
                url('image/clinic.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .glass-window {
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2rem;
            width: 90%;
            max-width: 500px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #222;
        }

        label {
            display: block;
            margin-top: 1rem;
            font-weight: 600;
        }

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

        @media (max-width: 600px) {
            .glass-window {
                padding: 1rem;
            }

            input[type="text"],
            button {
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>
    <div class="glass-window">
        <h2>Edit Prescription</h2>

        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Medicine:</label>
            <input type="text" name="medicine_name" value="<?php echo $row['medicine_name']; ?>" required>

            <label>Dosage:</label>
            <input type="text" name="dosage" value="<?php echo $row['dosage']; ?>" required>

            <label>Frequency:</label>
            <input type="text" name="frequency" value="<?php echo $row['frequency']; ?>" required>

            <label>Duration:</label>
            <input type="text" name="duration" value="<?php echo $row['duration']; ?>" required>

            <label>Instructions:</label>
            <input type="text" name="instructions" value="<?php echo $row['instructions']; ?>" required>

            <button type="submit" name="update">Update</button>
        </form>
    </div>
</body>

</html>
<?php
include 'connection.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id) {
    $sql = "SELECT * FROM `reviews` WHERE ID = $id";
    $result = mysqli_query($connect, $sql);
    $row = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $rate = $_POST['rate'];
    $feedback = $_POST['feedback'];

    $sql = "UPDATE `reviews` SET 
                `name` = '$name', 
                `age` = '$age', 
                `rate` = '$rate', 
                `feedback` = '$feedback' 
            WHERE ID = $id";

    if (mysqli_query($connect, $sql)) {
        header('Location: admin.php#reviews');
        exit;
    } else {
        die("Update Failed: " . mysqli_error($connect));
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Review</title>
    <style>
        /* Floating Window Styling for Appointment Schedule */
        #scheduleTable {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 60%;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            z-index: 1000;
            text-align: center;
            border: 1px solid #ddd;
            overflow-y: auto;
            max-height: 80vh;
        }

        #scheduleTable button {
            background-color: #f44336;
            color: white;
            padding: 10px;
            cursor: pointer;
            border: none;
            font-size: 16px;
            margin-top: 10px;
            border-radius: 6px;
        }

        #scheduleTable button:hover {
            background-color: #e53935;
        }

        #scheduleTable button:last-of-type {
            background-color: #102E50;
        }

        #scheduleTable button:last-of-type:hover {
            background-color: #0d2642;
        }

        #overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
                        url('image/clinic.jpg') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .appointment-container {
            max-width: 500px;
            padding: 30px 25px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #e0e0e0;
        }

        .appointment-container h1 {
            font-size: 20px;
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
        }

        .form-group label {
            font-size: 14px;
            color: #444;
            margin-bottom: 5px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 8px 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background-color: #fefefe;
        }

        input[type="submit"] {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            font-size: 15px;
            background-color: #608BC1;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #4FC3F7;
        }
    </style>
</head>
<body>

    <div class="appointment-container">
        <h1>Edit Review</h1>
        <form method="POST">
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
            </div>

            <div class="form-group">
                <label>Age:</label>
                <select name="age" required>
                    <?php
                    $ages = array_merge(
                        ["1 month", "2 months", "3 months", "4 months", "5 months", "6 months", "7 months", "8 months", "9 months", "10 months", "11 months"],
                        array_map(fn($y) => "$y year" . ($y > 1 ? "s" : "") . " old", range(1, 18))
                    );
                    foreach ($ages as $ageOption) {
                        $selected = $row['age'] === $ageOption ? 'selected' : '';
                        echo "<option value=\"$ageOption\" $selected>$ageOption</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Rate:</label>
                <select name="rate">
                    <?php
                    $ratings = ["⭐☆☆☆☆", "⭐⭐☆☆☆", "⭐⭐⭐☆☆", "⭐⭐⭐⭐☆", "⭐⭐⭐⭐⭐"];
                    foreach ($ratings as $rateOption) {
                        $selected = $row['rate'] === $rateOption ? 'selected' : '';
                        echo "<option value=\"$rateOption\" $selected>$rateOption</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Feedback:</label>
                <textarea name="feedback" rows="5" required><?= htmlspecialchars($row['feedback']) ?></textarea>
            </div>

            <input type="submit" name="update" value="SUBMIT FEEDBACK">
        </form>
    </div>

</body>
</html>

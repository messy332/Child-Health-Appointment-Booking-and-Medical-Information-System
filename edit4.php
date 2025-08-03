<?php

session_start();


include 'connection.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($connect, $_GET['id']);
    $sql = "SELECT * FROM `reviews` WHERE ID = '$id'";
    $result = mysqli_query($connect, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        die("Record not found.");
    }
}

if (isset($_POST['update'])) {
    $id = mysqli_real_escape_string($connect, $_GET['id']);
    $name = mysqli_real_escape_string($connect, $_POST['name']);
    $age = mysqli_real_escape_string($connect, $_POST['age']);
    $rate = mysqli_real_escape_string($connect, $_POST['rate']);
    $feedback = mysqli_real_escape_string($connect, $_POST['feedback']);

    if (
        ctype_lower(substr($name, 0, 1)) ||
        ctype_lower(substr($feedback, 0, 1))
    ) {
        $error = "The First Character it must be Capital Letter.";
    } else {
        $sql = "UPDATE `reviews` SET 
                `name` = '$name',
                `age` = '$age',
                `rate` = '$rate',
                `feedback` = '$feedback'
            WHERE ID = '$id'";

        if (mysqli_query($connect, $sql)) {
            header('Location: admin.php#reviews');
            exit();
        } else {
            die("Update Failed: " . mysqli_error($connect));
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Review</title>
    <link rel="icon" type="image/png" href="image/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-Fo3rlrZj/kTcW2VlzDkVHk4MQop1h6S1qq9nEOG+Sl6sS4eE7xkFhMzB/fjptxZ9+vlyrA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        * {
            box-sizing: border-box;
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

        .floating-form-container {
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

        .floating-form-container h1 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #222;
        }

        label {
            display: block;
            margin-top: 1rem;
            font-weight: 600;
        }

        input[type="text"],
        input[type="tel"],
        input[type="email"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 0.6rem;
            margin-top: 0.5rem;
            border: none;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.9);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        input[type="submit"],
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

        button:hover,
        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .floating-form-container a button {
            background-color: #6c757d;
            margin-top: 0.5rem;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.7);
        }

        .modal-content {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-content button {
            margin-top: 1rem;
            padding: 0.5rem 1rem;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
        }

        .error {
            color: red;
            margin-bottom: 1rem;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="floating-form-container">
        <h1>EDIT REVIEW</h1>

        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Age</label>
                <select name="age" required>
                    <?php
                    $ages = array(
                        "1 month",
                        "2 months",
                        "3 months",
                        "4 months",
                        "5 months",
                        "6 months",
                        "7 months",
                        "8 months",
                        "9 months",
                        "10 months",
                        "11 months",
                        "1 year old",
                        "2 years old",
                        "3 years old",
                        "4 years old",
                        "5 years old",
                        "6 years old",
                        "7 years old",
                        "8 years old",
                        "9 years old",
                        "10 years old",
                        "11 years old",
                        "12 years old",
                        "13 years old",
                        "14 years old",
                        "15 years old",
                        "16 years old",
                        "17 years old",
                        "18 years old"
                    );
                    foreach ($ages as $age) {
                        $selected = ($age == $row['age']) ? 'selected' : '';
                        echo "<option value='$age' $selected>$age</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Rating</label>
                <select name="rate" required>
                    <option value="⭐☆☆☆☆" <?php echo ($row['rate'] == '⭐☆☆☆☆') ? 'selected' : ''; ?>>⭐☆☆☆☆</option>
                    <option value="⭐⭐☆☆☆" <?php echo ($row['rate'] == '⭐⭐☆☆☆') ? 'selected' : ''; ?>>⭐⭐☆☆☆</option>
                    <option value="⭐⭐⭐☆☆" <?php echo ($row['rate'] == '⭐⭐⭐☆☆') ? 'selected' : ''; ?>>⭐⭐⭐☆☆</option>
                    <option value="⭐⭐⭐⭐☆" <?php echo ($row['rate'] == '⭐⭐⭐⭐☆') ? 'selected' : ''; ?>>⭐⭐⭐⭐☆</option>
                    <option value="⭐⭐⭐⭐⭐" <?php echo ($row['rate'] == '⭐⭐⭐⭐⭐') ? 'selected' : ''; ?>>⭐⭐⭐⭐⭐</option>
                </select>
            </div>

            <div class="form-group">
                <label>Feedback</label>
                <textarea name="feedback" required><?php echo htmlspecialchars($row['feedback']); ?></textarea>
            </div>

            <input type="submit" name="update" value="Update Review" />
            <a href="admin.php#reviews"><button type="button">Cancel</button></a>
        </form>
    </div>

</body>

</html>
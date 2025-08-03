<?php
session_start();

include 'db_patient_info.php'; 

if (isset($_SESSION['username'])) {
    header('Location: appointment.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Patient Information</title>
    <link rel="icon" type="image/png" href="image/CHABS_LOGO.png" />
    <link rel="stylesheet" href="css/patient_info.css" />
    <script src="js/patient_info.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #608BC1, #ff059f);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Floating window container */
        /* Floating window container */
        .floating-window {
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
            border-radius: 8px;
            width: 400px;
            max-width: 90%;
            position: relative;
            z-index: 1000;
            max-height: 500px; /* Limit the height */
            overflow-y: auto;   /* Add vertical scroll if needed */
        }


        /* Header of the floating window */
        .floating-window h1 {
            font-size: 24px;
            margin-bottom: 20px;
            text-align: center;
        }

        .floating-window p {
            font-size: 14px;
            color: #555;
            text-align: center;
        }
        /* Scrollbar styling for floating window */
        .floating-window::-webkit-scrollbar {
            width: 6px;
        }

        .floating-window::-webkit-scrollbar-track {
            background: transparent;
        }

        .floating-window::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.2);
            border-radius: 4px;
        }

        .floating-window:hover::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.4); /* Darker on hover */
        }


        /* Form styling */
        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        button {
            background-color: #608BC1;
            color: white;
            cursor: pointer;
            border: none;
            font-size: 16px;
        }

        button:hover {
            background-color:rgb(83, 186, 245);
        }

        /* Floating window close button */
        .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 20px;
            color: #888;
            cursor: pointer;
        }

        .close-btn:hover {
            color: #f00;
        }
                /* Dark mode overrides */
        body.dark-mode {
            background: linear-gradient(to right, #1a1a2e, #16213e);
            color: #eee;
        }

        body.dark-mode .floating-window {
            background-color: #2c2c2c;
            color: #fff;
        }

        body.dark-mode label {
            color: #ccc;
        }

        body.dark-mode input,
        body.dark-mode select {
            background-color: #1e1e1e;
            color: #fff;
            border: 1px solid #444;
        }

        body.dark-mode .floating-window::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.2);
        }

        body.dark-mode .floating-window:hover::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.4);
        }

        body.dark-mode .close-btn {
            color: #aaa;
        }
        body.dark-mode .close-btn:hover {
            color: #f00;
        }
        #toggleMode:hover {
            box-shadow: 0 0 4px rgba(0, 0, 0, 0.3);
        }

        body.dark-mode #toggleMode:hover {
            box-shadow: 0 0 4px rgba(255, 255, 255, 0.3);
        }


    </style>
</head>
<body>

    <div class="floating-window">
    <button id="toggleMode" title="Toggle Theme"
    style="position: absolute; top: 10px; left: 10px; width: 20px; height: 20px; border: none; border-radius: 4px; background: #fff; cursor: pointer;">
</button>

        <span class="close-btn" onclick="window.close();">×</span>
        <form action="db_patient_info.php" method="POST">
    <h1>Patient Details</h1>
    <p>Please fill in all the required information.</p>

    <div class="form-grid">
        <div class="form-group">
            <label>First Name:</label>
            <input type="text" name="fname" placeholder="e.g. Antonio" required>
        </div>

        <div class="form-group">
            <label>Last Name:</label>
            <input type="text" name="lname" placeholder="e.g. Luna" required>
        </div>

        <div class="form-group">
            <label>Age:</label>
            <select name="age" required>
                <?php
                for ($i = 1; $i <= 11; $i++) echo "<option value='{$i} month'>{$i} month(s)</option>";
                for ($i = 1; $i <= 18; $i++) echo "<option value='{$i} yrs/o'>{$i} yr(s)/o</option>";
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Sex:</label>
            <select name="sex" required>
                <option value="Female">Female</option>
                <option value="Male">Male</option>
            </select>
        </div>

        <div class="form-group">
            <label>Address:</label>
            <input type="text" name="add" required>
        </div>

        <div class="form-group">
            <label>Date of Birth:</label>
            <input type="date" name="date" required>
        </div>

        <div class="form-group">
            <label>Contact:</label>
            <input type="tel" name="num" placeholder="+63" required>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
    </div>

    <p style="font-size: 13px; text-align: center; margin-top: 10px;">
        By clicking <b>Submit</b>, you agree to our 
        <a href="#" onclick="showterms()" style="color: purple; text-decoration: underline;">Terms & Conditions</a> and 
        <a href="#" onclick="policy()" style="color: purple; text-decoration: underline;">Privacy Policy</a>.
    </p>

    <button type="submit" name="con">Submit</button>
</form>

    </div>
    <script>
        const toggleButton = document.getElementById('toggleMode');
        let darkMode = false;

        toggleButton.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            darkMode = !darkMode;

            // Change square color to reflect mode
            toggleButton.style.background = darkMode ? '#333' : '#fff';
});
</script>

</body>
</html>

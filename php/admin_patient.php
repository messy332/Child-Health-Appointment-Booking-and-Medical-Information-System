<?php
session_start();

include 'connection.php';

if (isset($_POST['con'])) {
    $email = $_POST['email'];

    // Check if user exists in registration table
    $sql = "SELECT ID, username FROM registration WHERE email = '$email'";
    $query = mysqli_query($connect, $sql);

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        $user_id = $row['ID'];
        $_SESSION['username'] = $row['username'];
    } else {
        echo "<script>
            alert('User is not registered. Please register before submitting patient information.');
            window.location.href = 'admin_reg.php';
            </script>";
        exit();
    }

    // Sanitize inputs
    $fname = mysqli_real_escape_string($connect, $_POST['fname']);
    $lname = mysqli_real_escape_string($connect, $_POST['lname']);
    $age = mysqli_real_escape_string($connect, $_POST['age']);
    $sex = mysqli_real_escape_string($connect, $_POST['sex']);
    $date = mysqli_real_escape_string($connect, $_POST['date']);
    $add = mysqli_real_escape_string($connect, $_POST['add']);
    $num = mysqli_real_escape_string($connect, $_POST['num']);

    // Insert query
    $sql = "INSERT INTO patient_information (`ID`, `F_name`, `L_name`, `Age`, `Sex`, `Date_Birth`, `Address`, `Contact_Number`, `Email`) 
            VALUES ($user_id, '$fname', '$lname', '$age', '$sex', '$date', '$add', '$num', '$email')";

    if (mysqli_query($connect, $sql)) {
        $_SESSION['patient_info_complete'] = true;
        header('Location: admin_appoint.php');
        exit();
    } else {
        echo "Error: " . mysqli_error($connect);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Patient Information</title>
    <link rel="icon" type="image/png" href="../clinic_system/image/logo.png">
    <link rel="stylesheet" href="css/patient_info.css" />
    <script src="../clinic_system/js/patient_info.js"></script>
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

        .floating-window {
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2rem;
            width: 90%;
            max-width: 500px;
            color: #333;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
        }

        h1 {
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
        select {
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
    </style>
</head>

<body>

    <div class="floating-window">
        <span class="close-btn" onclick="window.close();">×</span>
        <form action="" method="POST">
            <h1>Patient Details</h1>
            <p style="color: white;">Please fill in all the required information.</p>

            <div class="form-grid">
                <!-- Patient Info Inputs -->
                <div class="form-group"><label>First Name</label><input type="text" name="fname" required></div>
                <div class="form-group"><label>Last Name</label><input type="text" name="lname" required></div>
                <div class="form-group">
                    <label>Age</label>
                    <select name="age" required>
                        <?php
                        for ($i = 1; $i <= 11; $i++) echo "<option value='{$i} month'>{$i} month(s)</option>";
                        for ($i = 1; $i <= 18; $i++) echo "<option value='{$i} yrs/o'>{$i} yr(s)/o</option>";
                        ?>
                    </select>
                </div>
                <div class="form-group"><label>Sex</label>
                    <select name="sex" required>
                        <option value="Female">Female</option>
                        <option value="Male">Male</option>
                    </select>
                </div>
                <div class="form-group"><label>Address</label><input type="text" name="add" required></div>
                <div class="form-group"><label>Date of Birth</label><input type="date" name="date" required></div>
                <div class="form-group"><label>Contact</label><input type="tel" name="num" placeholder="+63" required></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
            </div>

            <p style="color: yellow; font-size: 15px; text-align: center; margin-top: 10px;">
                By clicking <b>Submit</b>, you agree to our
                <a href="#" onclick="showterms()" style="color: white; text-decoration: underline;">Terms & Conditions</a> and
                <a href="#" onclick="policy()" style="color: white; text-decoration: underline;">Privacy Policy</a>.
            </p>

            <button type="submit" name="con">Submit</button>
            <a href="admin_appoint.php">
    </div>

    <!-- Terms Modal -->
    <div id="terms" class="modal">
        <div class="modal-content">
            <p>
                The authorization and permission form for telemedicine and in-person consultations with the
                Child Health Appointment Booking and Medical Information System (CHABS) pediatricians allows
                parents/guardians to seek healthcare advice for children. The form allows physicians to ask about
                a child's medical history, conduct online examinations, undergo physical examinations, lab tests, and
                further medical evaluations. Patients consent to sharing their child's medical information with a
                pediatrician and authorized clinic personnel for medical purposes. The form also includes a recording
                policy/data protection policy, a service disclaimer, consent and financial agreement, and a parent/guardian's
                responsibility for costs incurred for consultations, laboratory tests, and prescriptions.
            </p>
            <button onclick="hideModal('terms')">Accept</button>
        </div>
    </div>

    <div id="privacy" class="modal">
        <div class="modal-content">
            <p>
                This Privacy Statement for Child Health outlines the clinic's policies regarding the collection, use, storage, sharing, and disposal of personal data processed by the clinic in connection with its Child Health Appointment Booking and Medical Information System. The clinic respects and values the data privacy rights of patients, clients, and users, ensuring that all personal data collected from patients, clients, and users is processed in adherence to the general principles of transparency, legitimate purpose, and proportionality.
                The terms 'anonymization' and 'consent' are defined as the terms used to describe the data subject, the data subject, the data sharing, processing, and the purposes of data collection. The clinic does not sell or disclose personal data to third parties without consent, except in cases required by law or to protect the rights, property, or safety of the clinic, its patients, or the public.
                The data subject has the rights to be informed, access, rectify, erase, object, and data portability. The clinic also has the right to retain and dispose of the data, including the right to access, delete, and access the data. The clinic also has the right to request the deletion of personal data, which can be done through a third-party service provider or a third-party service provider.
            </p>
            <button onclick="hideModal('privacy')">Accept</button>
        </div>
    </div>

    <script>
        function showterms() {
            document.getElementById('terms').style.display = 'flex';
        }

        function policy() {
            document.getElementById('privacy').style.display = 'flex';
        }

        function hideModal(id) {
            document.getElementById(id).style.display = 'none';
        }
    </script>
</body>

</html>
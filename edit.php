<?php

session_start();
if (!isset($_SESSION['session_user'])) {
  header("Location: dashboard.php");
  exit();
}

include 'connection.php';

// Fetch patient data based on ID
if (isset($_GET['id'])) {
  $id = mysqli_real_escape_string($connect, $_GET['id']);
  $sql = "SELECT * FROM patient_information WHERE ID = '$id'";
  $result = mysqli_query($connect, $sql);
  if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
  } else {
    die("Record not found.");
  }
}

// Update patient data
if (isset($_POST['update'])) {
  $id = mysqli_real_escape_string($connect, $_POST['ID']);
  $fname = mysqli_real_escape_string($connect, $_POST['fname']);
  $lname = mysqli_real_escape_string($connect, $_POST['lname']);
  $age = mysqli_real_escape_string($connect, $_POST['age']);
  $sex = mysqli_real_escape_string($connect, $_POST['sex']);
  $date = mysqli_real_escape_string($connect, $_POST['date']);
  $add = mysqli_real_escape_string($connect, $_POST['add']);
  $num = mysqli_real_escape_string($connect, $_POST['num']);
  $email = mysqli_real_escape_string($connect, $_POST['email']);

  if (
    ctype_lower(substr($fname, 0, 1)) ||
    ctype_lower(substr($lname, 0, 1)) ||
    ctype_lower(substr($add, 0, 1))
  ) {
    $error = "The First Character it must be Capital Letter.";
  } else {
    $sql = "UPDATE patient_information SET 
                F_name = '$fname', 
                L_name = '$lname', 
                Age = '$age', 
                Sex = '$sex', 
                Date_Birth = '$date', 
                Address = '$add', 
                Contact_Number = '$num', 
                Email = '$email' 
            WHERE ID = '$id'";
    $result = mysqli_query($connect, $sql);

    if ($result) {
      header('Location: admin.php#patient');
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
  <link rel="icon" type="image/png" href="image/logo.png">
  <title>Floating Patient Info Form</title>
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
      margin: 270px 0px 0px 0px;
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
    <h1>EDIT PATIENT DETAILS</h1>
    <!-- ERROR HANDLING -->
    <?php if (isset($error)): ?>
      <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
      <input type="hidden" name="ID" value="<?php echo $row['ID']; ?>">

      <div class="form-grid">
        <div class="form-group">
          <label>First Name</label>
          <input type="text" name="fname" placeholder="e.g. Antonio" value="<?php echo htmlspecialchars($row['F_name']); ?>" required>
        </div>

        <div class="form-group">
          <label>Last Name</label>
          <input type="text" name="lname" placeholder="e.g. Luna" value="<?php echo htmlspecialchars($row['L_name']); ?>" required>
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
              "1 y/o",
              "2 yrs/o",
              "3 yrs/o",
              "4 yrs/o",
              "5 yrs/o",
              "6 yrs/o",
              "7 yrs/o",
              "8 yrs/o",
              "9 yrs/o",
              "10 yrs/o",
              "11 yrs/o",
              "12 yrs/o",
              "13 yrs/o",
              "14 yrs/o",
              "15 yrs/o",
              "16 yrs/o",
              "17 yrs/o",
              "18 yrs/o"
            );
            foreach ($ages as $age) {
              $selected = ($age == $row['Age']) ? 'selected' : '';
              echo "<option value='$age' $selected>$age</option>";
            }
            ?>
          </select>
        </div>

        <div class="form-group">
          <label>Sex</label>
          <select name="sex" required>
            <option value="Female" <?php echo ($row['Sex'] == 'Female') ? 'selected' : ''; ?>>Female</option>
            <option value="Male" <?php echo ($row['Sex'] == 'Male') ? 'selected' : ''; ?>>Male</option>
          </select>
        </div>

        <div class="form-group">
          <label>Address</label>
          <input type="text" name="add" value="<?php echo htmlspecialchars($row['Address']); ?>" required>
        </div>

        <div class="form-group">
          <label>Date of Birth</label>
          <input type="date" name="date" value="<?php echo htmlspecialchars($row['Date_Birth']); ?>" required>
        </div>

        <div class="form-group">
          <label>Contact</label>
          <input type="tel" name="num" placeholder="+63" value="<?php echo htmlspecialchars($row['Contact_Number']); ?>" required>
        </div>

        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" value="<?php echo htmlspecialchars($row['Email']); ?>" required>
        </div>
      </div>

      <p style="color: yellow; font-size: 15px; text-align: center; margin-top: 10px;">
        By clicking <b>Submit</b>, you agree to our
        <a href="#" onclick="showterms()" style="color: white; text-decoration: underline;">Terms & Conditions</a> and
        <a href="#" onclick="policy()" style="color: white; text-decoration: underline;">Privacy Policy</a>.
      </p>

      <input type="submit" name="update" value="Update" />
      <a href="admin.php#patient"><button type="button">Cancel</button></a>
    </form>
  </div>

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
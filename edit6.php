<?php
include 'connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM `complaints` WHERE ID= $id";
    $result = mysqli_query($connect, $sql);

    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $symptoms = $_POST['symptoms'];
    $duration = $_POST['duration'];
    $severity = $_POST['severity'];

    $sql = "UPDATE `complaints` SET `symptoms`='$symptoms',`duration`='$duration',`severity`='$severity' WHERE ID = $id";
    $result = mysqli_query($connect, $sql);

    if ($result) {
        header('location: patient_dashboard.php');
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
        <label for="symptoms">Symptoms: </label>
        <select name="symptoms">
            <option value="" <?php if ($row['symptoms'] == '') echo 'selected'; ?>></option>
            <option value="Fever" <?php if ($row['symptoms'] == 'Fever') echo 'selected'; ?>>Fever</option>
            <option value="Cough" <?php if ($row['symptoms'] == 'Cough') echo 'selected'; ?>>Cough</option>
            <option value="Cold" <?php if ($row['symptoms'] == 'Cold') echo 'selected'; ?>>Cold</option>
            <option value="Headache" <?php if ($row['symptoms'] == 'Headache') echo 'selected'; ?>>Headache</option>
            <option value="Sore Throat" <?php if ($row['symptoms'] == 'Sore Throat') echo 'selected'; ?>>Sore Throat</option>
            <option value="Stomach Pain" <?php if ($row['symptoms'] == 'Stomach Pain') echo 'selected'; ?>>Stomach Pain</option>
            <option value="Diarrhea" <?php if ($row['symptoms'] == 'Diarrhea') echo 'selected'; ?>>Diarrhea</option>
            <option value="Vomiting" <?php if ($row['symptoms'] == 'Vomiting') echo 'selected'; ?>>Vomiting</option>
            <option value="Skin Rash" <?php if ($row['symptoms'] == 'Skin Rash') echo 'selected'; ?>>Skin Rash</option>
            <option value="Ear Pain" <?php if ($row['symptoms'] == 'Ear Pain') echo 'selected'; ?>>Ear Pain</option>
            <option value="Eye Redness" <?php if ($row['symptoms'] == 'Eye Redness') echo 'selected'; ?>>Eye Redness</option>
            <option value="Body Pain" <?php if ($row['symptoms'] == 'Body Pain') echo 'selected'; ?>>Body Pain</option>
            <option value="Fatigue" <?php if ($row['symptoms'] == 'Fatigue') echo 'selected'; ?>>Fatigue</option>
            <option value="Difficulty Breathing" <?php if ($row['symptoms'] == 'Difficulty Breathing') echo 'selected'; ?>>Difficulty Breathing</option>
            <option value="Dizziness" <?php if ($row['symptoms'] == 'Dizziness') echo 'selected'; ?>>Dizziness</option>
            <option value="Nausea" <?php if ($row['symptoms'] == 'Nausea') echo 'selected'; ?>>Nausea</option>
            <option value="Chest Pain" <?php if ($row['symptoms'] == 'Chest Pain') echo 'selected'; ?>>Chest Pain</option>
            <option value="Toothache" <?php if ($row['symptoms'] == 'Toothache') echo 'selected'; ?>>Toothache</option>
            <option value="Itching" <?php if ($row['symptoms'] == 'Itching') echo 'selected'; ?>>Itching</option>
            <option value="Loss of Appetite" <?php if ($row['symptoms'] == 'Loss of Appetite') echo 'selected'; ?>>Loss of Appetite</option>
            <option value="Crying Excessively" <?php if ($row['symptoms'] == 'Crying Excessively') echo 'selected'; ?>>Crying Excessively</option>
            <option value="Poor Feeding" <?php if ($row['symptoms'] == 'Poor Feeding') echo 'selected'; ?>>Poor Feeding</option>
            <option value="High Temperature in Infant" <?php if ($row['symptoms'] == 'High Temperature in Infant') echo 'selected'; ?>>High Temperature in Infant</option>
            <option value="Vomiting After feeding" <?php if ($row['symptoms'] == 'Vomiting After feeding') echo 'selected'; ?>>Vomiting After feeding</option>
            <option value="Diaper Rash" <?php if ($row['symptoms'] == 'Diaper Rash') echo 'selected'; ?>>Diaper Rash</option>
            <option value="High Blood Pressure" <?php if ($row['symptoms'] == 'High Blood Pressure') echo 'selected'; ?>>High Blood Pressure</option>
            <option value="Joint Pain" <?php if ($row['symptoms'] == 'Joint Pain') echo 'selected'; ?>>Joint Pain</option>
            <option value="Swelling" <?php if ($row['symptoms'] == 'Swelling') echo 'selected'; ?>>Swelling</option>
            <option value="Blured Vision" <?php if ($row['symptoms'] == 'Blured Vision') echo 'selected'; ?>>Blured Vision</option>
        </select>
        <br><br>

        <label for="duration">Duration: </label>
        <select name="duration" required>
            <option value=""></option>
            <option value="1day" <?php if ($row['duration'] == '1day') echo 'selected'; ?>>1 day</option>
            <option value="2days" <?php if ($row['duration'] == '2days') echo 'selected'; ?>>2 days</option>
            <option value="3days" <?php if ($row['duration'] == '3days') echo 'selected'; ?>>3 days</option>
            <option value="4days" <?php if ($row['duration'] == '4days') echo 'selected'; ?>>4 days</option>
            <option value="5days" <?php if ($row['duration'] == '5days') echo 'selected'; ?>>5 days</option>
            <option value="6days" <?php if ($row['duration'] == '6days') echo 'selected'; ?>>6 days</option>
            <option value="7days" <?php if ($row['duration'] == '7days') echo 'selected'; ?>>7 days</option>
            <option value="8days" <?php if ($row['duration'] == '8days') echo 'selected'; ?>>8 days</option>
            <option value="9days" <?php if ($row['duration'] == '9days') echo 'selected'; ?>>9 days</option>
            <option value="10days" <?php if ($row['duration'] == '10days') echo 'selected'; ?>>10 days</option>
            <option value="11days" <?php if ($row['duration'] == '11days') echo 'selected'; ?>>11 days</option>
            <option value="12days" <?php if ($row['duration'] == '12days') echo 'selected'; ?>>12 days</option>
            <option value="13days" <?php if ($row['duration'] == '13days') echo 'selected'; ?>>13 days</option>
            <option value="14days" <?php if ($row['duration'] == '14days') echo 'selected'; ?>>14 days</option>
            <option value="15days" <?php if ($row['duration'] == '15days') echo 'selected'; ?>>15 days</option>
            <option value="16days" <?php if ($row['duration'] == '16days') echo 'selected'; ?>>16 days</option>
            <option value="17days" <?php if ($row['duration'] == '17 days') echo 'selected'; ?>>17 days</option>
            <option value="18days" <?php if ($row['duration'] == '18days') echo 'selected'; ?>>18 days</option>
            <option value="19days" <?php if ($row['duration'] == '19days') echo 'selected'; ?>>19 days</option>
            <option value="20days" <?php if ($row['duration'] == '20days') echo 'selected'; ?>>20 days</option>
            <option value="21days" <?php if ($row['duration'] == '21days') echo 'selected'; ?>>21 days</option>
            <option value="22days" <?php if ($row['duration'] == '22days') echo 'selected'; ?>>22 days</option>
            <option value="23days" <?php if ($row['duration'] == '23days') echo 'selected'; ?>>23 days</option>
            <option value="24days" <?php if ($row['duration'] == '24days') echo 'selected'; ?>>24 days</option>
            <option value="25days" <?php if ($row['duration'] == '25days') echo 'selected'; ?>>25 days</option>
            <option value="26days" <?php if ($row['duration'] == '26days') echo 'selected'; ?>>26 days</option>
            <option value="27days" <?php if ($row['duration'] == '27days') echo 'selected'; ?>>27 days</option>
            <option value="28days" <?php if ($row['duration'] == '28days') echo 'selected'; ?>>28 days</option>
            <option value="29days" <?php if ($row['duration'] == '29days') echo 'selected'; ?>>29 days</option>
            <option value="1month" <?php if ($row['duration'] == '1months') echo 'selected'; ?>>1 month</option>
            <option value="2months" <?php if ($row['duration'] == '2months') echo 'selected'; ?>>2 months</option>
            <option value="3months" <?php if ($row['duration'] == '3months') echo 'selected'; ?>>3 months</option>
            <option value="4months" <?php if ($row['duration'] == '4months') echo 'selected'; ?>>4 months</option>
            <option value="5months" <?php if ($row['duration'] == '5months') echo 'selected'; ?>>5 months</option>
            <option value="6months" <?php if ($row['duration'] == '6months') echo 'selected'; ?>>6 months</option>
            <option value="7months" <?php if ($row['duration'] == '7months') echo 'selected'; ?>>7 months</option>
            <option value="8months" <?php if ($row['duration'] == '8months') echo 'selected'; ?>>8 months</option>
            <option value="9months" <?php if ($row['duration'] == '9months') echo 'selected'; ?>>9 months</option>
            <option value="10months" <?php if ($row['duration'] == '10months') echo 'selected'; ?>>10 months</option>
            <option value="11months" <?php if ($row['duration'] == '11months') echo 'selected'; ?>>11 months</option>
            <option value="1year" <?php if ($row['duration'] == '1year') echo 'selected'; ?>>1 year</option>
            <option value="2year" <?php if ($row['duration'] == '2years') echo 'selected'; ?>>2 years</option>
            <option value="3year" <?php if ($row['duration'] == '3years') echo 'selected'; ?>>3 years</option>
            <option value="4year" <?php if ($row['duration'] == '4years') echo 'selected'; ?>>4 years</option>
            <option value="5year" <?php if ($row['duration'] == '5years') echo 'selected'; ?>>5 years</option>
            <option value="6year" <?php if ($row['duration'] == '6years') echo 'selected'; ?>>6 years</option>
            <option value="7year" <?php if ($row['duration'] == '7years') echo 'selected'; ?>>7 years</option>
            <option value="8year" <?php if ($row['duration'] == '8years') echo 'selected'; ?>>8 years</option>
            <option value="9year" <?php if ($row['duration'] == '9years') echo 'selected'; ?>>9 years</option>
            <option value="10year" <?php if ($row['duration'] == '10years') echo 'selected'; ?>>10 years</option>
        </select>
        <br><br>

        <label>Severity: </label>
        <select name="severity">
            <option value="" <?php if ($row['severity'] == '') echo 'selected'; ?>></option>
            <option value="Mild" <?php if ($row['severity'] == 'Mild') echo 'selected'; ?>>Mild</option>
            <option value="Moderate" <?php if ($row['severity'] == 'Moderate') echo 'selected'; ?>>Moderate</option>
            <option value="Severe" <?php if ($row['severity'] == 'Severe') echo 'selected'; ?>>Severe</option>
        </select>
        <br><br>

        <input type="submit" name="update" value="Update">
    </form>
</body>

</html>
<?php
mysqli_close($connect);
?>
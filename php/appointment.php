<?php
session_start();

if (isset($_SESSION['username'])) {
    header('location: login.php');
    exit();
}

include 'db_appointment.php';

$sql = "SELECT date, time, type FROM appointments_details ORDER BY date, time";
$result = mysqli_query($connect, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($connect));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE-Edge" />
    <title>Appointment</title>
    <link rel="icon" type="image/png" href="image/LOGO.png">
    <link rel="stylesheet" href="css/appointment.css">
    <script defer src="js/appointment.js"></script>
</head>

<style>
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
</style>

<body>
    <!-- Overlay for Floating Schedule Window -->
    <div id="overlay" onclick="closeSchedule()"></div>

    <!-- Appointment Schedule Table (Floating Window) -->
    <div id="scheduleTable">
        <button onclick="closeSchedule()">Close</button>
        <p style="text-align: center;">
            <strong>Appointment Schedule</strong><br>
            Please select another time and date that are not in the list below.
        </p>
        <table border="1px solid rgb(0 0 0)" style="margin: 0 auto; width: 100%; text-align: center; border-collapse: collapse;">
            <tr>
                <th>DATE</th>
                <th>TIME</th>
                <th>TYPE</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['date']); ?></td>
                    <td><?php echo htmlspecialchars($row['time']); ?></td>
                    <td><?php echo htmlspecialchars($row['type']); ?></td>
                </tr>
            <?php } ?>
        </table>

    </div>

    <!-- Compact Appointment Form inside a Box -->
    <section class="appointment-container">
        <h1>PEDIATRICS APPOINTMENT NOW!</h1>
        <form action="db_appointment.php" method="POST">
            <div class="form-group">
                <label for="date">Date:</label>
                <input type="date" name="date" id="date" required>
            </div>
            <div class="form-group">
                <label for="time">Time:</label>
                <input type="time" name="time" id="time" required>
            </div>
            <div class="form-group">
                <label for="type">Type:</label>
                <select name="type" id="type" required>
                    <option value=""></option>
                    <option value="Physical Visit">Physical Visit</option>
                    <option value="Telemedicine">Telemedicine</option>
                </select>
            </div>
            <div class="form-group">
                <label for="symptoms">Symptoms: </label>
                <select name="symptoms">
                    <option value=""></option>
                    <?php
                    $symptoms = [
                        "Fever", "Cough", "Cold", "Headache", "Sore Throat", "Stomach Pain", "Diarrhea",
                        "Vomiting", "Skin Rash", "Ear Pain", "Eye Redness", "Body Pain", "Fatigue",
                        "Difficulty Breathing", "Dizziness", "Nausea", "Chest Pain", "Toothache", "Itching",
                        "Loss of Appetite", "Crying Excessively", "Poor Feeding", "High Temperature in Infant",
                        "Vomiting After feeding", "Diaper Rash", "High Blood Pressure", "Joint Pain",
                        "Swelling", "Blured Vision"
                    ];
                    foreach ($symptoms as $symptom) {
                        echo "<option value='{$symptom}'>{$symptom}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="duration">Duration: </label>
                <select name="duration">
                    <option value=""></option>
                    <?php
                    for ($i = 1; $i <= 29; $i++) {
                        echo "<option value='{$i}days'>{$i} day" . ($i > 1 ? "s" : "") . "</option>";
                    }
                    for ($i = 1; $i <= 11; $i++) {
                        echo "<option value='{$i}months'>{$i} month" . ($i > 1 ? "s" : "") . "</option>";
                    }
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='{$i}year'>{$i} year" . ($i > 1 ? "s" : "") . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label>Severity: </label>
                <select name="severity">
                    <option value=""></option>
                    <?php
                    $severities = ["Mild", "Moderate", "Severe"];
                    foreach ($severities as $severity) {
                        echo "<option value='{$severity}'>{$severity}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" required>
            </div>
            <input type="submit" name="continue" value="Book Appointment Now"
                onmouseover="this.style.background='#4FC3F7'"
                onmouseout="this.style.background='#608BC1'">
                <button type="button" onclick="toggleSchedule()" style="margin-top: 12px; background-color: #608BC1; color: white; padding: 10px 16px; border: none; border-radius: 6px; cursor: pointer; width: 100%;">
    View Appointment Schedule
</button>
        </form>
    </section>
</body>
<script defer src="js/appointment.js"></script>

</html>
<?php
mysqli_close($connect);
?>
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

    <!-- Link to External CSS File -->
    <link rel="stylesheet" href="css/appointment.css">

    <!-- Link to External JavaScript File -->
    <script defer src="js/appointment.js"></script>
</head>

<body>
    <!-- Toggle Button -->
    <section style="text-align: center;">
        <button onclick="toggleSchedule()" style="padding: 8px 16px; margin-top: 20px; cursor: pointer; border: transparent; background: #102E50; color: #ffff">
            View Appointment Schedule
        </button>
    </section>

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
                    <option value="Fever">Fever</option>
                    <option value="Cough">Cough</option>
                    <option value="Cold">Cold</option>
                    <option value="Headache">Headache</option>
                    <option value="Sore Throat">Sore Throat</option>
                    <option value="Stomach Pain">Stomach Pain</option>
                    <option value="Diarrhea">Diarrhea</option>
                    <option value="Vomiting">Vomiting</option>
                    <option value="Skin Rash">Skin Rash</option>
                    <option value="Ear Pain">Ear Pain</option>
                    <option value="Eye Redness">Eye Redness</option>
                    <option value="Body Pain">Body Pain</option>
                    <option value="Fatigue">Fatigue</option>
                    <option value="Difficulty Breathing">Difficulty Breathing</option>
                    <option value="Dizziness">Dizziness</option>
                    <option value="Nausea">Nausea</option>
                    <option value="Chest Pain">Chest Pain</option>
                    <option value="Toothache">Toothache</option>
                    <option value="Itching">Itching</option>
                    <option value="Loss of Appetite">Loss of Appetite</option>
                    <option value="Crying Excessively">Crying Excessively</option>
                    <option value="Poor Feeding">Poor Feeding</option>
                    <option value="High Temperature in Infant">High Temperature in Infant</option>
                    <option value="Vomiting After feeding">Vomiting After feeding</option>
                    <option value="Diaper Rash">Diaper Rash</option>
                    <option value="High Blood Pressure">High Blood Pressure</option>
                    <option value="Joint Pain">Joint Pain</option>
                    <option value="Swelling">Swelling</option>
                    <option value="Blured Vision">Blured Vision</option>
                </select>
            </div>
            <div class="form-group">
                <label for="duration">Duration: </label>
                <select name="duartion">
                    <option value=""></option>
                    <option value="1day">1 day</option>
                    <option value="2days">2 days</option>
                    <option value="3days">3 days</option>
                    <option value="4days">4 days</option>
                    <option value="5days">5 days</option>
                    <option value="6days">6 days</option>
                    <option value="7days">7 days</option>
                    <option value="8days">8 days</option>
                    <option value="9days">9 days</option>
                    <option value="10days">10 days</option>
                    <option value="11days">11 days</option>
                    <option value="12days">12 days</option>
                    <option value="13days">13 days</option>
                    <option value="14days">14 days</option>
                    <option value="15days">15 days</option>
                    <option value="16days">16 days</option>
                    <option value="17days">17 days</option>
                    <option value="18days">18 days</option>
                    <option value="19days">19 days</option>
                    <option value="20days">20 days</option>
                    <option value="21days">21 days</option>
                    <option value="22days">22 days</option>
                    <option value="23days">23 days</option>
                    <option value="24days">24 days</option>
                    <option value="25days">25 days</option>
                    <option value="26days">26 days</option>
                    <option value="27days">27 days</option>
                    <option value="28days">28 days</option>
                    <option value="29days">29 days</option>
                    <option value="1month">1 month</option>
                    <option value="2months">2 months</option>
                    <option value="3months">3 months</option>
                    <option value="4months">4 months</option>
                    <option value="5months">5 months</option>
                    <option value="6months">6 months</option>
                    <option value="7months">7 months</option>
                    <option value="8months">8 months</option>
                    <option value="9months">9 months</option>
                    <option value="10months">10 months</option>
                    <option value="11months">11 months</option>
                    <option value="1year">1 year</option>
                    <option value="2year">2 years</option>
                    <option value="3year">3 years</option>
                    <option value="4year">4 years</option>
                    <option value="5year">5 years</option>
                    <option value="6year">6 years</option>
                    <option value="7year">7 years</option>
                    <option value="8year">8 years</option>
                    <option value="9year">9 years</option>
                    <option value="10year">10 years</option>
                </select>
            </div>
            <div class="form-group">
                <label>Severity: </label>
                <select name="severity">
                    <option value=""></option>
                    <option value="Mild">Mild</option>
                    <option value="Moderate">Moderate</option>
                    <option value="Severe">Severe</option>
                </select>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" required>
            </div>
            <input type="submit" name="continue" value="Book Appointment">
        </form>
    </section>
    <br><br>
</body>

</html>
<?php
mysqli_close($connect);
?>
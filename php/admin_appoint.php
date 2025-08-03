<?php
include 'connection.php';

// Include PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

if (isset($_POST['continue'])) {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $type = $_POST['type'];
    $email = $_POST['email']; // Assuming user provides email

    // Complaints
    $cause = $_POST['cause'];
    $symptoms = $_POST['symptoms'];
    $duration = $_POST['duration'];
    $severity = $_POST['severity'];

    // Check for duplicate appointments with more detailed error message
    $sql = "SELECT time, type FROM appointments_details WHERE date = '$date' AND time = '$time'";
    $result = mysqli_query($connect, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $existing_time = $row['time'];
        $existing_type = $row['type'];

        // Convert time to 12-hour format for better readability
        $time_obj = new DateTime($existing_time);
        $formatted_time = $time_obj->format('h:i A');

        echo "<script>
            alert('This time slot is already booked on $date at $formatted_time for $existing_type.\\n\\nPlease choose a different time or date.');
            window.location.href = 'admin_appoint.php';
        </script>";
        exit();
    }

    // Check if the date is in the past
    $current_date = new DateTime();
    $appointment_date = new DateTime($date);
    if ($appointment_date < $current_date) {
        echo "<script>
    alert('Cannot book appointments for past dates. Please select a future date.');
    window.location.href = 'admin_appoint.php';
</script>";
        exit;
    }

    // Step 1: Get Patient ID from `patient_information`
    $sql = "SELECT ID FROM patient_information WHERE Email = '$email'";
    $result = mysqli_query($connect, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        $patient_id = $row['ID'];
        // Check if the patient already has an appointment (to prevent duplicate primary key)
        $check_query = mysqli_query($connect, "SELECT * FROM appointments_details WHERE ID = '$patient_id'");
        if (mysqli_num_rows($check_query) > 0) {
            echo "<script>
            alert('This email is already registered with an appointment.');
            window.location.href = 'admin_appoint.php';
        </script>";
            exit();
        }

        // Step 2: Insert appointment with Patient_ID
        $sql = "INSERT INTO `appointments_details`(`ID`, `date`, `time`, `type`)
              VALUES ('$patient_id', '$date', '$time', '$type')";
        $data = mysqli_query($connect, $sql);

        $sql1 = "INSERT INTO `complaints`(`ID`,`cause`,`symptoms`, `duration`, `severity`)
              VALUES ('$patient_id','$cause','$symptoms', '$duration', '$severity')";
        $data1 = mysqli_query($connect, $sql1);

        $sql2 = "INSERT INTO `prescriptions`(`ID`) VALUES ('$patient_id')";
        $data2 = mysqli_query($connect, $sql2);

        // Send confirmation email
        if ($data && $data1 && $data2) {
            $_SESSION['appointment_booked'] = true; // Set the session variable
            $mail = new PHPMailer(true);
            try {
                // SMTP settings
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'parmindercristoria@gmail.com';
                $mail->Password = 'qiuh nfke iaxs tvch';    // app password 
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                // Email content
                $mail->setFrom('parmindercristoria@gmail.com', 'CHABS Pediatrics');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Your CHABS Appointment Booking Confirmation';
                $mail->Body = "
                    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                        <h2 style='color: #102E50;'>Appointment Successfully Booked!</h2>
                        
                        <p>Dear Patient,</p>
                        
                        <p>Thank you for booking your appointment with <strong style='color: #102E50;'>CHABS Pediatrics</strong>.</p>
                        
                        <div style='background-color: #f5f5f5; padding: 15px; border-radius: 5px; margin: 15px 0;'>
                            <h3 style='color: #102E50; margin-top: 0;'>Appointment Details:</h3>
                            <ul style='padding-left: 20px;'>
                                <li><strong>Date:</strong> $date</li>
                                <li><strong>Time:</strong> $time</li>
                                <li><strong>Type:</strong> $type</li>
                                <li><strong>Symptoms:</strong> $symptoms</li>
                                <li><strong>Duration:</strong> $duration</li>
                                <li><strong>Severity:</strong> $severity</li>
                            </ul>
                        </div>
                        
                        <p>We will review your information and contact you if we need any additional details.</p>
                        <p>Please check your account regularly for schedule updates.</p>
                        <p>If you need to modify your appointment, please contact us.</p>
                        
                        <div style='margin: 20px 0; border-top: 1px solid #ddd; padding-top: 15px;'>
                            <h4 style='margin-bottom: 10px;'>Contact Information:</h4>
                            <p style='margin: 5px 0;'>
                                <strong>Email:</strong> chabs@gmail.com<br>
                                <strong>Phone:</strong> (+63) 938 290 7739<br>
                                <strong>Address:</strong> A.Atega Street, Cabadbaran City, Agusan Del Norte
                            </p>
                        </div>
                        
                        <p style='margin-top: 20px;'>Best regards,<br>
                        <strong style='color: #102E50;'>CHABS Pediatrics Team</strong></p>
                    </div>
                ";

                $mail->send();
                echo "<script>
                    alert('Appointment booked successfully! You will receive a confirmation email shortly.');
                    window.location.href = 'admin.php#patient';
                </script>";
                exit();
            } catch (Exception $e) {
                // If email fails but appointment was saved
                error_log("Email failed for appointment. Error: {$mail->ErrorInfo}");
                echo "<script>
                    alert('Appointment booked successfully! Email notification failed.');
                    window.location.href = 'admin.php#patient';
                </script>";
                exit();
            }
        } else {
            echo "<script>
                alert('Error saving appointment: " . mysqli_error($connect) . "');
                window.location.href = 'admin_appoint.php';
            </script>";
            exit();
        }
    } else {
        echo "<script>
            alert('Patient not found. Please register first.');
            window.location.href = 'admin.php#patient';
        </script>";
        exit();
    }
}
?>

<?php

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
    <link rel="icon" type="image/png" href="../image/LOGO.png">
    <link rel="stylesheet" href="../css/appointment.css">
    <script defer src="js/appointment.js"></script>
    <script>
        // Prevent back button navigation
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function() {
            window.history.pushState(null, "", window.location.href);
        };

        // Clear browser history on page load
        window.onload = function() {
            if (window.performance && window.performance.navigation.type === window.performance.navigation.TYPE_BACK_FORWARD) {
                window.location.href = 'patient_dashboard.php';
            }
        };
    </script>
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

    .calendar-container {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .calendar-header button {
        background: #608BC1;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        cursor: pointer;
    }

    .calendar-grid {
        width: 100%;
    }

    .calendar-days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        text-align: center;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .calendar-dates {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 5px;
    }

    .calendar-date {
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #ddd;
        cursor: pointer;
        position: relative;
        background-color: white;
    }

    .calendar-date.has-appointment {
        background-color: white;
        color: #333;
        font-weight: normal;
        border: 1px solid #ddd;
        box-shadow: none;
    }

    .calendar-date.has-appointment:hover {
        background-color: #f5f5f5;
        transform: none;
    }

    .calendar-date.has-appointment::after {
        display: none;
    }

    .calendar-date.today {
        background-color: white;
        color: #333;
        font-weight: normal;
        border: 1px solid #ddd;
    }

    .calendar-date.today.has-appointment {
        background-color: white;
        color: #333;
        border: 1px solid #ddd;
    }

    .calendar-date.other-month {
        color: #ccc;
    }

    .appointment-details-popup {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.2);
        z-index: 1000;
        min-width: 300px;
        max-width: 90%;
        max-height: 80vh;
        overflow-y: auto;
    }

    .appointment-details-content {
        position: relative;
    }

    .close-popup {
        position: absolute;
        right: 10px;
        top: 5px;
        font-size: 24px;
        cursor: pointer;
        color: #666;
    }

    .close-popup:hover {
        color: #000;
    }

    .appointment-item {
        background: #f5f5f5;
        margin: 10px 0;
        padding: 10px;
        border-radius: 4px;
        border-left: 4px solid #608BC1;
    }

    .appointment-time {
        font-weight: bold;
        color: #1976d2;
    }

    .appointment-type {
        color: #666;
        font-style: italic;
    }

    .calendar-date {
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .calendar-date:hover {
        background-color: #f5f5f5;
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
        <div class="calendar-container">
            <div class="calendar-header">
                <button onclick="previousMonth()">&lt;</button>
                <h2 id="currentMonth"></h2>
                <button onclick="nextMonth()">&gt;</button>
            </div>
            <div class="calendar-grid">
                <div class="calendar-days">
                    <div>Sun</div>
                    <div>Mon</div>
                    <div>Tue</div>
                    <div>Wed</div>
                    <div>Thu</div>
                    <div>Fri</div>
                    <div>Sat</div>
                </div>
                <div id="calendarDates" class="calendar-dates"></div>
            </div>
        </div>
    </div>

    <!-- Appointment Details Popup -->
    <div id="appointmentDetails" class="appointment-details-popup">
        <div class="appointment-details-content">
            <span class="close-popup" onclick="closeAppointmentDetails()">&times;</span>
            <h3 id="selectedDate"></h3>
            <div id="appointmentList"></div>
        </div>
    </div>

    <!-- Compact Appointment Form inside a Box -->
    <section class="appointment-container">
        <h1>PEDIATRICS APPOINTMENT NOW!</h1>
        <form action="" method="POST">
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
                        "Fever",
                        "Cough",
                        "Cold",
                        "Headache",
                        "Sore Throat",
                        "Stomach Pain",
                        "Diarrhea",
                        "Vomiting",
                        "Skin Rash",
                        "Ear Pain",
                        "Eye Redness",
                        "Body Pain",
                        "Fatigue",
                        "Difficulty Breathing",
                        "Dizziness",
                        "Nausea",
                        "Chest Pain",
                        "Toothache",
                        "Itching",
                        "Loss of Appetite",
                        "Crying Excessively",
                        "Poor Feeding",
                        "High Temperature in Infant",
                        "Vomiting After feeding",
                        "Diaper Rash",
                        "High Blood Pressure",
                        "Joint Pain",
                        "Swelling",
                        "Blured Vision"
                    ];
                    foreach ($symptoms as $symptom) {
                        echo "<option value='{$symptom}'>{$symptom}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="symptoms">Cause: </label>
                <select name="cause">
                    <option value=""></option>
                    <?php
                    $cause = [
                        "Influenza",
                        "COVID-19",
                        "Malaria",
                        "Dengue",
                        "UTI",
                        "Pneumonia",
                        "Tonsillitis",
                        "Anemia",
                        "Hypothyroidism",
                        "Chronic Fatigue Syndrome",
                        "Diabetes",
                        "Depression",
                        "Viral Infection",
                        "Fibromyalgia",
                        "Arthritis",
                        "Inflammation",
                        "Injury",
                        "Cellulitis",
                        "Kidney Disease",
                        "Congestive Heart Failure",
                        "Gastroenteritis",
                        "Hepatitis",
                        "Cancer",
                        "Anorexia Nervosa",
                        "Asthma",
                        "Acute Bronchitis",
                        "Tuberculosis",
                        "Rhinovirus Infection",
                        "Allergic Rhinitis",
                        "Streptococcal Pharyngitis",
                        "Bronchiolitis",
                        "Heart Failure",
                        "Pleurisy",
                        "Heart Attack",
                        "Costochondritis",
                        "Migraine",
                        "Sinusitis",
                        "Tension Headache",
                        "Meningitis",
                        "Appendicitis",
                        "Constipation",
                        "Food Poisoning",
                        "Otitis Media",
                        "Swimmer's Ear",
                        "Impacted Wax",
                        "Dental Caries",
                        "Pulpitis",
                        "Gum Disease",
                        "Rheumatoid Arthritis",
                        "Lupus",
                        "Gout",
                        "Lactose Intolerance",
                        "IBS",
                        "Pyloric Stenosis",
                        "Early Pregnancy",
                        "Gastritis",
                        "Motion Sickness",
                        "Gastroesophageal Reflux",
                        "Colic",
                        "Refractive Errors",
                        "Cataracts",
                        "Glaucoma",
                        "Diabetic Retinopathy",
                        "Teething",
                        "Hunger",
                        "Oral Thrush",
                        "Cleft Palate",
                        "Congenital Heart Defect",
                        "RSV",
                        "Sepsis",
                        "Contact Dermatitis",
                        "Fungal Infection",
                        "Allergic Reaction",
                        "Measles",
                        "Chickenpox",
                        "Eczema",
                        "Allergic Dermatitis",
                        "Scabies",
                        "Conjunctivitis",
                        "Vertigo",
                        "Low Blood Pressure",
                        "Dehydration",
                        "Essential Hypertension",
                        "Stress",
                        "Hyperthyroidism"
                    ];
                    foreach ($cause as $cause) {
                        echo "<option value='{$cause}'>{$cause}</option>";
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

<script>
    let currentDate = new Date();
    let appointments = <?php
                        $appointments = [];
                        while ($row = mysqli_fetch_assoc($result)) {
                            $appointments[] = [
                                'date' => $row['date'],
                                'time' => $row['time'],
                                'type' => $row['type']
                            ];
                        }
                        echo json_encode($appointments);
                        ?>;

    function showAppointmentDetails(date) {
        const dateStr = date.toISOString().split('T')[0];
        const dayAppointments = appointments.filter(apt => apt.date === dateStr);

        const popup = document.getElementById('appointmentDetails');
        const selectedDate = document.getElementById('selectedDate');
        const appointmentList = document.getElementById('appointmentList');

        selectedDate.textContent = date.toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        if (dayAppointments.length === 0) {
            appointmentList.innerHTML = '<p>No appointments scheduled for this date.</p>';
        } else {
            appointmentList.innerHTML = dayAppointments.map(apt => {
                // Convert 24-hour time to 12-hour format
                const [hours, minutes] = apt.time.split(':');
                const time = new Date();
                time.setHours(parseInt(hours), parseInt(minutes));
                const formattedTime = time.toLocaleTimeString('en-US', {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                });

                return `
                <div class="appointment-item">
                    <div class="appointment-time">${formattedTime}</div>
                    <div class="appointment-type">${apt.type}</div>
                </div>
            `;
            }).join('');
        }

        popup.style.display = 'block';
    }

    function closeAppointmentDetails() {
        document.getElementById('appointmentDetails').style.display = 'none';
    }

    function renderCalendar() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();

        const firstDay = new Date(year, month, 1);
        const lastDay = new Date(year, month + 1, 0);

        document.getElementById('currentMonth').textContent =
            `${firstDay.toLocaleString('default', { month: 'long' })} ${year}`;

        const datesContainer = document.getElementById('calendarDates');
        datesContainer.innerHTML = '';

        // Add empty cells for days before the first day of the month
        for (let i = 0; i < firstDay.getDay(); i++) {
            const emptyCell = document.createElement('div');
            emptyCell.className = 'calendar-date other-month';
            datesContainer.appendChild(emptyCell);
        }

        // Add cells for each day of the month
        for (let day = 1; day <= lastDay.getDate(); day++) {
            const dateCell = document.createElement('div');
            dateCell.className = 'calendar-date';
            dateCell.textContent = day;

            const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            const currentDate = new Date(year, month, day);

            // Check if this date has appointments
            const dayAppointments = appointments.filter(apt => apt.date === dateStr);
            if (dayAppointments.length > 0) {
                dateCell.classList.add('has-appointment');
            }

            // Highlight today
            const today = new Date();
            if (day === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
                dateCell.classList.add('today');
            }

            // Add click event to show appointments
            dateCell.onclick = () => showAppointmentDetails(currentDate);

            datesContainer.appendChild(dateCell);
        }
    }

    function previousMonth() {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
    }

    function nextMonth() {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
    }

    // Close popup when clicking outside
    window.onclick = function(event) {
        const popup = document.getElementById('appointmentDetails');
        if (event.target === popup) {
            closeAppointmentDetails();
        }
    }

    // Initial render
    document.addEventListener('DOMContentLoaded', renderCalendar);
</script>

</html>
<?php
mysqli_close($connect);
?>
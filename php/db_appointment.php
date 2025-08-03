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
            window.location.href = 'appointment.php';
        </script>";
        exit();
    }

    // Check if the date is in the past
    $current_date = new DateTime();
    $appointment_date = new DateTime($date);
    if ($appointment_date < $current_date) {
        echo "<script>
            alert('Cannot book appointments for past dates. Please select a future date.');
            window.location.href = 'appointment.php';
        </script>";
        exit();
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
            window.location.href = 'appointment.php';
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
                echo "<script>alert('Appointment booked successfully! You will receive a confirmation email shortly.');</script>";
                header('location: login.php');
                exit();
            } catch (Exception $e) {
                // If email fails but appointment was saved
                error_log("Email failed for appointment. Error: {$mail->ErrorInfo}");
                echo "<script>alert('Appointment booked successfully! Email notification failed.');</script>";
                header('location: appointment.php');
                exit();
            }
        } else {
            echo "Error: " . mysqli_error($connect);
        }
    } else {
        echo "<script>alert('Patient not found. Please register first.');</script>";
    }
}

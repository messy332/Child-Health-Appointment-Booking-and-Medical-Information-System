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
    $symptoms = $_POST['symptoms'];
    $duration = $_POST['duartion']; 
    $severity = $_POST['severity'];

    // Step 1: Get Patient ID from `patient_information`
    $sql = "SELECT ID FROM patient_information WHERE Email = '$email'";
    $result = mysqli_query($connect, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        $patient_id = $row['ID'];

        // Step 2: Insert appointment with Patient_ID
        $sql = "INSERT INTO `appointments_details`(`ID`, `date`, `time`, `type`)
              VALUES ('$patient_id', '$date', '$time', '$type')";
        $data = mysqli_query($connect, $sql);

        $sql1 = "INSERT INTO `complaints`(`ID`,`symptoms`, `duration`, `severity`)
              VALUES ('$patient_id','$symptoms', '$duration', '$severity')";
        $data1 = mysqli_query($connect, $sql1);

        $sql2 = "INSERT INTO `prescriptions`(`ID`) VALUES ('$patient_id')";
        $data2 = mysqli_query($connect, $sql2);

        // Send confirmation email
        if ($data && $data1 && $data2) {
            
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
                header('location: login.php');
                exit();
            }
        } else {
            echo "Error: " . mysqli_error($connect);
        }
    } else {
        echo "<script>alert('Patient not found. Please register first.');</script>";
    }
}
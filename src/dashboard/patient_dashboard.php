<?php
session_start();

// Check if user is logged in and is a patient
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'patient') {
    header('Location: login.php');
    exit();
}

include 'connection.php';

// Get patient's information
$patient_id = $_SESSION['user_id'];
$patient_info = $_SESSION['patient_info'];

// Query for patient's appointments
$appointments_sql = "SELECT 
    a.appointment_id,
    a.appointment_date,
    a.appointment_time,
    a.reason_for_visit,
    a.status,
    a.prescription,
    a.doctor_notes,
    CONCAT(d.F_name, ' ', d.L_name) as doctor_name,
    d.specialization
FROM appointments_details a
LEFT JOIN doctors d ON a.doctor_id = d.ID
WHERE a.patient_id = $patient_id
ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$appointments_result = mysqli_query($connect, $appointments_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - CHABS</title>
    <link rel="icon" type="image/png" href="image/logo.png">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding: 0;
            background: #f0f2f5;
        }
        .header {
            background: #1e2a3a;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .logo {
            width: 35px;
            height: 35px;
            padding: 5px;
            border-radius: 4px;
            background: white;
        }
        .dashboard-title {
            color: white;
            font-size: 20px;
            margin: 0;
            font-weight: normal;
        }
        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .notification-icon {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .notification-dot {
            width: 8px;
            height: 8px;
            background: #4CAF50;
            border-radius: 50%;
            display: inline-block;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 8px;
            color: white;
            font-size: 14px;
        }
        .logout-btn {
            color: white;
            text-decoration: none;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .main-content {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .card-title {
            color: #1e2a3a;
            font-size: 20px;
            margin: 0 0 20px 0;
            font-weight: 500;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .info-table td:first-child {
            background: #5c7693;
            color: white;
            padding: 12px 15px;
            width: 150px;
        }
        .info-table td:last-child {
            padding: 12px 15px;
        }
        .appointments-section {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .appointments-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .appointments-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white;
        }
        .appointments-table th {
            background: #5c7693;
            color: white;
            padding: 12px 15px;
            text-align: left;
        }
        .appointments-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #edf2f7;
        }
        .no-appointments {
            text-align: center;
            padding: 20px;
            color: #666;
        }
        .book-btn {
            display: inline-block;
            background: #1e2a3a;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
        }
        .action-btn {
            margin-right: 5px;
        }
        .btn-reschedule {
            background: #ffc107;
            color: #000;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-confirmed {
            background: #d4edda;
            color: #155724;
        }
        .status-completed {
            background: #cce5ff;
            color: #004085;
        }
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        .prescription-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 8px;
            margin: 0;
            font-size: 14px;
            color: #333;
        }
        .no-prescription {
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <img src="image/logo.png" alt="CHABS Logo" class="logo">
            <h1 class="dashboard-title">CHABS Dashboard</h1>
        </div>
        <div class="header-right">
            <a href="#" class="notification-icon">
                🔔
                <span class="notification-dot"></span>
            </a>
            <div class="user-info">
                👤
                <span><?php echo htmlspecialchars($patient_info['F_name']); ?></span>
            </div>
            <a href="logout.php" class="logout-btn">
                Logout
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="card">
            <h2 class="card-title">Personal Information</h2>
            <table class="info-table">
                <tr>
                    <td>Full Name</td>
                    <td><?php echo htmlspecialchars($patient_info['F_name'] . ' ' . $patient_info['L_name']); ?></td>
                </tr>
                <tr>
                    <td>Age</td>
                    <td><?php echo htmlspecialchars($patient_info['Age']); ?></td>
                </tr>
                <tr>
                    <td>Sex</td>
                    <td><?php echo htmlspecialchars($patient_info['Sex']); ?></td>
                </tr>
                <tr>
                    <td>Date of Birth</td>
                    <td><?php echo htmlspecialchars(date('M d, Y', strtotime($patient_info['Date_Birth']))); ?></td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td><?php echo htmlspecialchars($patient_info['Address']); ?></td>
                </tr>
                <tr>
                    <td>Contact</td>
                    <td><?php echo htmlspecialchars($patient_info['Contact_Number']); ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><?php echo htmlspecialchars($patient_info['Email']); ?></td>
                </tr>
            </table>
        </div>

        <div class="card">
            <h2 class="card-title">Appointments</h2>
            <table class="appointments-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Prescription</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($appointments_result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($appointments_result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars(date('M d, Y', strtotime($row['appointment_date']))); ?></td>
                                <td><?php echo htmlspecialchars(date('h:i A', strtotime($row['appointment_time']))); ?></td>
                                <td><?php echo htmlspecialchars($row['reason_for_visit']); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($row['prescription']): ?>
                                        <?php echo htmlspecialchars($row['prescription']); ?>
                                    <?php else: ?>
                                        <span class="no-prescription">No prescription</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="no-appointments">No appointments found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div style="text-align: right; margin-top: 20px;">
                <a href="appointment.php" class="book-btn">+ Book New Appointment</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php mysqli_close($connect); ?> 
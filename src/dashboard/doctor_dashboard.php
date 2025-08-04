<?php
session_start();

// Check if user is logged in and is a doctor
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'doctor') {
    header('Location: login.php');
    exit();
}

include 'connection.php';

// Get doctor's information
$doctor_id = $_SESSION['user_id'];
$doctor_info = $_SESSION['doctor_info'];

// Query for appointments
$appointments_sql = "SELECT 
    a.appointment_id,
    p.F_name,
    p.L_name,
    a.appointment_date,
    a.appointment_time,
    a.reason_for_visit,
    a.status
FROM appointments_details a
JOIN patient_information p ON a.patient_id = p.ID
WHERE a.status != 'cancelled'
ORDER BY a.appointment_date ASC, a.appointment_time ASC";

$appointments_result = mysqli_query($connect, $appointments_sql);

// Query for today's appointments
$today_sql = "SELECT 
    a.appointment_id,
    p.F_name,
    p.L_name,
    a.appointment_date,
    a.appointment_time,
    a.reason_for_visit,
    a.status
FROM appointments_details a
JOIN patient_information p ON a.patient_id = p.ID
WHERE a.status != 'cancelled' AND a.appointment_date = CURDATE()
ORDER BY a.appointment_date ASC, a.appointment_time ASC";

$today_result = mysqli_query($connect, $today_sql);

// Query for pending appointments
$pending_sql = "SELECT 
    a.appointment_id,
    p.F_name,
    p.L_name,
    a.appointment_date,
    a.appointment_time,
    a.reason_for_visit,
    a.status
FROM appointments_details a
JOIN patient_information p ON a.patient_id = p.ID
WHERE a.status = 'pending'
ORDER BY a.appointment_date ASC, a.appointment_time ASC";

$pending_result = mysqli_query($connect, $pending_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - CHABS</title>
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
            width: 24px;
            height: 24px;
            background: white;
            padding: 5px;
            border-radius: 4px;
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
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }
        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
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
        .appointments-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .appointments-table th {
            background: #5c7693;
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-weight: normal;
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
        .appointments-section {
            margin-top: 30px;
        }
        .section-header {
            color: #1e2a3a;
            font-size: 20px;
            margin: 0 0 20px 0;
            font-weight: 500;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
        }
        .status-pending {
            background-color: #ffd700;
        }
        .status-approved {
            background-color: #4CAF50;
            color: white;
        }
        .status-rejected {
            background-color: #f44336;
            color: white;
        }
        .action-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            margin-right: 5px;
            cursor: pointer;
        }
        .btn-approve {
            background-color: #4CAF50;
            color: white;
        }
        .btn-reschedule {
            background-color: #ffd700;
        }
        .btn-reject {
            background-color: #f44336;
            color: white;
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
                <span><?php echo htmlspecialchars($doctor_info['F_name']); ?></span>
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
                    <td>Dr. <?php echo htmlspecialchars($doctor_info['F_name'] . ' ' . $doctor_info['L_name']); ?></td>
                </tr>
                <tr>
                    <td>Specialization</td>
                    <td><?php echo htmlspecialchars($doctor_info['specialization']); ?></td>
                </tr>
                <tr>
                    <td>License Number</td>
                    <td><?php echo htmlspecialchars($doctor_info['license_number']); ?></td>
                </tr>
                <tr>
                    <td>Contact</td>
                    <td><?php echo htmlspecialchars($doctor_info['contact_number']); ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><?php echo htmlspecialchars($doctor_info['email']); ?></td>
                </tr>
            </table>
        </div>

        <div class="appointments-section">
            <h2 class="section-header">Today's Appointments</h2>
            <?php if (mysqli_num_rows($today_result) > 0): ?>
            <table class="appointments-table">
                <tr>
                    <th>Patient Name</th>
                    <th>Time</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php while($row = mysqli_fetch_assoc($today_result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['F_name'] . ' ' . $row['L_name']); ?></td>
                    <td><?php echo htmlspecialchars(date('h:i A', strtotime($row['appointment_time']))); ?></td>
                    <td><?php echo htmlspecialchars($row['reason_for_visit']); ?></td>
                    <td>
                        <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                            <?php echo ucfirst($row['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if($row['status'] == 'pending'): ?>
                        <a href="approve.php?id=<?php echo $row['appointment_id']; ?>" class="action-btn btn-approve">Approve</a>
                        <a href="schedule.php?id=<?php echo $row['appointment_id']; ?>" class="action-btn btn-reschedule">Schedule</a>
                        <a href="reject.php?id=<?php echo $row['appointment_id']; ?>" class="action-btn btn-reject">Reject</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
            <?php else: ?>
            <div class="no-appointments">No appointments scheduled for today</div>
            <?php endif; ?>

            <h2 class="section-header">Pending Appointments</h2>
            <?php if (mysqli_num_rows($pending_result) > 0): ?>
            <table class="appointments-table">
                <tr>
                    <th>Patient Name</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Reason</th>
                    <th>Actions</th>
                </tr>
                <?php while($row = mysqli_fetch_assoc($pending_result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['F_name'] . ' ' . $row['L_name']); ?></td>
                    <td><?php echo htmlspecialchars(date('M d, Y', strtotime($row['appointment_date']))); ?></td>
                    <td><?php echo htmlspecialchars(date('h:i A', strtotime($row['appointment_time']))); ?></td>
                    <td><?php echo htmlspecialchars($row['reason_for_visit']); ?></td>
                    <td>
                        <a href="approve.php?id=<?php echo $row['appointment_id']; ?>" class="action-btn btn-approve">Approve</a>
                        <a href="schedule.php?id=<?php echo $row['appointment_id']; ?>" class="action-btn btn-reschedule">Schedule</a>
                        <a href="reject.php?id=<?php echo $row['appointment_id']; ?>" class="action-btn btn-reject">Reject</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
            <?php else: ?>
            <div class="no-appointments">No pending appointments</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php mysqli_close($connect); ?>
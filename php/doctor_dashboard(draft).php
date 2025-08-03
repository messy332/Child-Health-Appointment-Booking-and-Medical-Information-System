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
                <span>Doctor Name</span>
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
                <tr><td>Full Name</td><td>Dr. John Doe</td></tr>
                <tr><td>Specialization</td><td>Pediatrics</td></tr>
                <tr><td>License Number</td><td>MD-123456</td></tr>
                <tr><td>Contact</td><td>+1234567890</td></tr>
                <tr><td>Email</td><td>doctor@example.com</td></tr>
            </table>
        </div>

        <div class="appointments-section">
            <h2 class="section-header">Today's Appointments</h2>
            <table class="appointments-table">
                <tr>
                    <th>Patient Name</th>
                    <th>Time</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <tr>
                    <td>Jane Smith</td>
                    <td>10:00 AM</td>
                    <td>Fever & Cough</td>
                    <td><span class="status-badge status-pending">Pending</span></td>
                    <td>
                        <button class="action-btn btn-approve">Approve</button>
                        <button class="action-btn btn-reschedule">Schedule</button>
                        <button class="action-btn btn-reject">Reject</button>
                    </td>
                </tr>
            </table>

            <h2 class="section-header">Pending Appointments</h2>
            <table class="appointments-table">
                <tr>
                    <th>Patient Name</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Reason</th>
                    <th>Actions</th>
                </tr>
                <tr>
                    <td>John Smith</td>
                    <td>Apr 18, 2025</td>
                    <td>02:30 PM</td>
                    <td>Vaccination</td>
                    <td>
                        <button class="action-btn btn-approve">Approve</button>
                        <button class="action-btn btn-reschedule">Schedule</button>
                        <button class="action-btn btn-reject">Reject</button>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Patient Dashboard - CHABS</title>
  <link rel="icon" type="image/png" href="image/logo.png" />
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
    .no-prescription {
      color: #666;
      font-style: italic;
    }
  </style>
</head>
<body>
  <div class="header">
    <div class="header-left">
      <img src="image/logo.png" alt="CHABS Logo" class="logo" />
      <h1 class="dashboard-title">CHABS Dashboard</h1>
    </div>
    <div class="header-right">
      <a href="#" class="notification-icon">
        🔔
        <span class="notification-dot"></span>
      </a>
      <div class="user-info">
        👤
        <span>Patient Name</span>
      </div>
      <a href="#" class="logout-btn">Logout</a>
    </div>
  </div>

  <div class="main-content">
    <div class="card">
      <h2 class="card-title">Personal Information</h2>
      <table class="info-table">
        <tr><td>Full Name</td><td>John Doe</td></tr>
        <tr><td>Age</td><td>25</td></tr>
        <tr><td>Sex</td><td>Male</td></tr>
        <tr><td>Date of Birth</td><td>Jan 01, 2000</td></tr>
        <tr><td>Address</td><td>123 Example Street</td></tr>
        <tr><td>Contact</td><td>0912-345-6789</td></tr>
        <tr><td>Email</td><td>johndoe@email.com</td></tr>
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
          <tr>
            <td>Apr 01, 2025</td>
            <td>09:00 AM</td>
            <td>Regular Checkup</td>
            <td><span class="status-badge status-confirmed">Confirmed</span></td>
            <td>Paracetamol 500mg</td>
          </tr>
          <tr>
            <td>Mar 15, 2025</td>
            <td>02:30 PM</td>
            <td>Follow-up</td>
            <td><span class="status-badge status-completed">Completed</span></td>
            <td><span class="no-prescription">No prescription</span></td>
          </tr>
        </tbody>
      </table>
      <div style="text-align: right; margin-top: 20px;">
        <a href="#" class="book-btn">+ Book New Appointment</a>
      </div>
    </div>
  </div>
</body>
</html>

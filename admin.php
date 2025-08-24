<?php
session_start();

// Check if user is logged in as admin
if (!isset($_SESSION['session_user'])) {
    header('Location: login.php');
    exit();
}

// Prevent directory traversal
$current_page = basename($_SERVER['PHP_SELF']);
if ($current_page !== 'admin.php') {
    header('Location: admin.php');
    exit();
}

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
header("Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0");

// Add security headers
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Content-Security-Policy: default-src 'self' 'unsafe-inline' 'unsafe-eval' https: data:;");

include 'connection.php';

// Global search functionality
$search_results = [];
if (isset($_GET['global_search']) && !empty($_GET['global_search'])) {
    $search_term = mysqli_real_escape_string($connect, $_GET['global_search']);

    // Search in patient information
    $sql_patients = "SELECT * FROM patient_information 
                    WHERE F_name LIKE '%$search_term%' 
                    OR L_name LIKE '%$search_term%' 
                    OR ID LIKE '%$search_term%' 
                    OR Email LIKE '%$search_term%'";
    $result_patients = mysqli_query($connect, $sql_patients);
    if ($result_patients) {
        while ($row = mysqli_fetch_assoc($result_patients)) {
            $search_results['patients'][] = $row;
        }
    }

    // Search in appointments
    $sql_appointments = "SELECT * FROM appointments_details 
                        WHERE ID LIKE '%$search_term%' 
                        OR date LIKE '%$search_term%' 
                        OR time LIKE '%$search_term%'";
    $result_appointments = mysqli_query($connect, $sql_appointments);
    if ($result_appointments) {
        while ($row = mysqli_fetch_assoc($result_appointments)) {
            $search_results['appointments'][] = $row;
        }
    }

    // Search in complaints
    $sql_complaints = "SELECT * FROM complaints 
                      WHERE symptoms LIKE '%$search_term%' 
                      OR duration LIKE '%$search_term%'";
    $result_complaints = mysqli_query($connect, $sql_complaints);
    if ($result_complaints) {
        while ($row = mysqli_fetch_assoc($result_complaints)) {
            $search_results['complaints'][] = $row;
        }
    }

    // Search in prescriptions
    $sql_prescriptions = "SELECT * FROM prescriptions 
                         WHERE medicine_name LIKE '%$search_term%' 
                         OR dosage LIKE '%$search_term%'";
    $result_prescriptions = mysqli_query($connect, $sql_prescriptions);
    if ($result_prescriptions) {
        while ($row = mysqli_fetch_assoc($result_prescriptions)) {
            $search_results['prescriptions'][] = $row;
        }
    }

    // Search in Doctor Details
    $sql_doctor_details = "SELECT * FROM doctor_details
                         WHERE F_name LIKE '%$search_term%' 
                         OR `License_no.` LIKE '%$search_term%'";
    $result_doctor_details = mysqli_query($connect, $sql_doctor_details);
    if ($result_doctor_details) {
        while ($row = mysqli_fetch_assoc($result_doctor_details)) {
            $search_results['doctor_details'][] = $row;
        }
    }

    // Search in Doctor Registration
    $sql_doctor_registration = "SELECT * FROM doctor_registration
      WHERE username LIKE '%$search_term%' 
      OR password LIKE '%$search_term%'";
    $result_doctor_registration = mysqli_query($connect, $sql_doctor_registration);
    if ($result_doctor_registration) {
        while ($row = mysqli_fetch_assoc($result_doctor_registration)) {
            $search_results['doctor_registration'][] = $row;
        }
    }

    // Search in Reviews
    $sql_reviews = "SELECT * FROM reviews
    WHERE name LIKE '%$search_term%' 
    OR feedback LIKE '%$search_term%'
    OR rate LIKE '%$search_term%'";
    $result_reviews = mysqli_query($connect, $sql_reviews);
    if ($result_reviews) {
        while ($row = mysqli_fetch_assoc($result_reviews)) {
            $search_results['reviews'][] = $row;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ei=edge">
    <link rel="stylesheet" href="../clinic_system/css/navi.css">
    <link rel="icon" type="image/png" href="image/logo.png">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <title>admin/dashboard</title>

    <style>
        #month-container,
        #month-container1 {
            display: none;
            margin-top: 10px;
        }

        #message {
            margin-top: 20px;
        }

        #message1 {
            margin-top: 50px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }




        .global-search {
            position: absolute;
            top: 50px;
            left: 55%;
            transform: translateX(-50%);
            max-width: 600px;
            width: 90%;
            background: var(--color);
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            z-index: 100;
        }

        .global-search form {
            display: flex;
            gap: 10px;
        }

        .global-search input {
            padding: 1px 2px 1px 2px;
            border: 1px solid var(--color2);
            border-radius: 4px;
            width: 100%;
        }

        .global-search button {
            padding: 8px;
            background: #123458;
            color: var(--color);
            border: none;
            border-radius: 4px;
            cursor: pointer;
            white-space: nowrap;
        }

        .global-search button:hover {
            background: var(--hover-color);
        }

        .search-results {
            position: fixed;
            top: 100px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 1200px;
            max-height: 70vh;
            overflow-y: auto;
            background: var(--color);
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            z-index: 99;
        }

        .search-results h2 {
            text-align: center;
            margin-bottom: 20px;
            color: var(--text-color);
        }

        .result-section {
            margin-bottom: 20px;
        }

        .result-section h3 {
            color: var(--text-color);
            margin-bottom: 10px;
        }

        .result-section table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background: var(--color);
        }

        .result-section th,
        .result-section td {
            padding: 8px;
            border: 1px solid var(--color2);
            text-align: left;
        }

        .result-section th {
            background: var(--color2);
            color: var(--color);
        }

        .result-section tr:nth-child(even) {
            background: rgba(0, 0, 0, 0.05);
        }
    </style>

</head>

<body>
    <nav class="sidenav close">
        <header>
            <div class="image-text">
                <span class="image">
                </span>

                <div>
                    <div>
                        <p style="color: #ffff; margin: 5px 0px 0px 1400px">
                            <i class='bx bxs-user' style="color: #ffff; position: absolute;margin: 0px 0px 0px -20px"></i>Admin
                            <i class='bx bxs-circle' style="margin: -15px 0px 0px -35px; position: absolute; font-size: 12px; color: green"></i>
                        </p>
                    </div>
                </div>

            </div>

            <div class="toogle">
                <i class='bx bx-menu tooglep'></i>
            </div>
            <div class="menu-bar">
                <div class="menu">
                    <ul class="menu-links">
                        <li class="nav-link">
                            <a href="#dashboard" class="link">
                                <i class='bx bx-home icons'></i>
                                <span class="text nav-text">Dashboard
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <?php if (!empty($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>


            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#patient" class="link">
                            <i class='bx bxs-user-detail icons'></i>
                            <span class="text nav-text">Patient</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#appointment" class="link">
                            <i class='bx bx-calendar-alt icons'></i>
                            <span class="text nav-text">Appointment</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#complaints" class="link">
                            <i class='bx bx-user-voice icons'></i>
                            <span class="text nav-text">Complaints</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#prescription" class="link">
                            <i class='bx bx-edit icons'></i>
                            <span class="text nav-text">Prescription</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#records" class="link">
                            <i class='bx bx-calendar-alt icons'></i>
                            <span class="text nav-text">Physical Visit Record</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#records1" class="link">
                            <i class='bx bx-calendar-alt icons'></i>
                            <span class="text nav-text">Telemedicine Record</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#user" class="link">
                            <i class='bx bx-user-circle icons'></i>
                            <span class="text nav-text">User Account Management</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#doctor" class="link">
                            <i class='bx bx-user-circle icons'></i>
                            <span class="text nav-text">Doctor Account Management</span>
                        </a>
                    </li>
                </ul>
            </div>


            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#terms" class="link">
                            <i class='bx bx-book-open icons'></i>
                            <span class="text nav-text">Terms & Conditions</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#privacy" class="link">
                            <i class='bx bxs-lock-alt icons'></i>
                            <span class="text nav-text">Privacy & Policy</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#reviews" class="link">
                            <i class='bx bx-star icons'></i>
                            <span class="text nav-text">Reviews</span>
                        </a>
                    </li>
                </ul>
            </div>


            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="logout.php" class="link">
                            <i class='bx bx-log-out icons'></i>
                            <span class="text nav-text">Logout</span>
                        </a>
                    </li>
                </ul>
            </div>
        </header>

        <div class="container"></div>

    </nav>
    <!-- SECTION -->

    <main class="main-content">
        <section id="dashboard" class="dash section-content">
            <nav class="navi1">
                <div class="container1">Dashboard</div>
            </nav>

            <img src="./image/name1.png" alt="name.png" class="logo">

            <div class="global-search">
                <form method="GET" action="">
                    <input type="text" name="global_search" placeholder="Search Patient/Doctor..." value="<?php echo isset($_GET['global_search']) ? htmlspecialchars($_GET['global_search']) : ''; ?>">
                    <button type="submit"><i class='bx bx-search'></i> Search</button>
                </form>
            </div>


            <!-- =========================================================================================SEARCH RESULT========================================================================================= -->


            <?php if (isset($_GET['global_search']) && !empty($_GET['global_search'])): ?>
                <div class="search-results" style="margin-top: 20px; padding: 20px;">
                    <h2 style="text-align: center; margin-bottom: 20px;">Search Results for "<?php echo htmlspecialchars($_GET['global_search']); ?>"</h2>

                    <?php if (!empty($search_results)): ?>
                        <?php if (!empty($search_results['patients'])): ?>
                            <div class="result-section">
                                <h3>Patients</h3>
                                <table>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Age</th>
                                        <th>Contact</th>
                                    </tr>
                                    <?php foreach ($search_results['patients'] as $patient): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($patient['ID']); ?></td>
                                            <td><?php echo htmlspecialchars($patient['F_name'] . ' ' . $patient['L_name']); ?></td>
                                            <td><?php echo htmlspecialchars($patient['Email']); ?></td>
                                            <td><?php echo htmlspecialchars($patient['Age']); ?></td>
                                            <td><?php echo htmlspecialchars($patient['Contact_Number']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($search_results['appointments'])): ?>
                            <div class="result-section">
                                <h3>Appointments</h3>
                                <table>
                                    <tr>
                                        <th>ID</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                    </tr>
                                    <?php foreach ($search_results['appointments'] as $appointment): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($appointment['ID']); ?></td>
                                            <td><?php echo htmlspecialchars($appointment['date']); ?></td>
                                            <td><?php echo htmlspecialchars($appointment['time']); ?></td>
                                            <td><?php echo htmlspecialchars($appointment['status']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($search_results['complaints'])): ?>
                            <div class="result-section">
                                <h3>Complaints</h3>
                                <table>
                                    <tr>
                                        <th>ID</th>
                                        <th>Symptoms</th>
                                        <th>Duration</th>
                                    </tr>
                                    <?php foreach ($search_results['complaints'] as $complaint): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($complaint['ID']); ?></td>
                                            <td><?php echo htmlspecialchars($complaint['symptoms']); ?></td>
                                            <td><?php echo htmlspecialchars($complaint['duration']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($search_results['prescriptions'])): ?>
                            <div class="result-section">
                                <h3>Prescriptions</h3>
                                <table>
                                    <tr>
                                        <th>ID</th>
                                        <th>Medicine Name</th>
                                        <th>Dosage</th>
                                    </tr>
                                    <?php foreach ($search_results['prescriptions'] as $prescription): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($prescription['id']); ?></td>
                                            <td><?php echo htmlspecialchars($prescription['medicine_name']); ?></td>
                                            <td><?php echo htmlspecialchars($prescription['dosage']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($search_results['doctor_details'])): ?>
                            <div class="result-section">
                                <h3>Doctors</h3>
                                <table>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Specialization</th>
                                        <th>License No.</th>
                                    </tr>
                                    <?php foreach ($search_results['doctor_details'] as $doctor): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($doctor['ID']); ?></td>
                                            <td><?php echo htmlspecialchars($doctor['F_name'] . ' ' . $doctor['L_name']); ?></td>
                                            <td><?php echo htmlspecialchars($doctor['Email']); ?></td>
                                            <td><?php echo htmlspecialchars($doctor['Specialization']); ?></td>
                                            <td><?php echo htmlspecialchars($doctor['License_no.']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($search_results['doctor_registration'])): ?>
                            <div class="result-section">
                                <h3>Doctor Registrations</h3>
                                <table>
                                    <tr>
                                        <th>ID</th>
                                        <th>user</th>
                                        <th>password</th>
                                    </tr>
                                    <?php foreach ($search_results['doctor_registration'] as $doctor_reg): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($doctor_reg['ID']); ?></td>
                                            <td><?php echo htmlspecialchars($doctor_reg['username']); ?></td>
                                            <td><?php echo htmlspecialchars($doctor_reg['password']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($search_results['reviews'])): ?>
                            <div class="result-section">
                                <h3>Reviews</h3>
                                <table>
                                    <tr>
                                        <th>Name</th>
                                        <th>Age</th>
                                        <th>Rating</th>
                                        <th>Feedback</th>
                                    </tr>
                                    <?php foreach ($search_results['reviews'] as $review): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($review['name']); ?></td>
                                            <td><?php echo htmlspecialchars($review['age']); ?></td>
                                            <td><?php echo htmlspecialchars($review['rate']); ?></td>
                                            <td><?php echo htmlspecialchars($review['feedback']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($search_results['registration'])): ?>
                            <div class="result-section">
                                <h3>Registrations</h3>
                                <table>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                    </tr>
                                    <?php foreach ($search_results['registration'] as $reg): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($reg['ID']); ?></td>
                                            <td><?php echo htmlspecialchars($reg['F_name'] . ' ' . $reg['L_name']); ?></td>
                                            <td><?php echo htmlspecialchars($reg['Email']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <p style="text-align: center;">No results found.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>





            <!-- ======================================================REPORTS======================================================-->

            <div class="container">
                <div class="container6"><i class='bx bx-laptop lap'></i>
                    <?php
                    include 'connection.php';

                    $sql = "SELECT COUNT(`type`) AS telemedicine_count FROM `appointments_details` WHERE `type` = 'Telemedicine'";
                    $result = mysqli_query($connect, $sql);

                    if (!$result) {
                        die("Connection Failed: " . mysqli_connect_error());
                    }

                    if (mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                    ?>

                        <table style="margin: 70px 0px 0px 0px; font-size: 24px;">
                            <tr>
                                <th style="background: transparent;border: none"><?php echo $row['telemedicine_count']; ?></th>
                            </tr>
                        </table>
                    <?php

                    } else {
                        echo "No data Found!";
                    }
                    mysqli_close($connect);
                    ?>
                    <div style="margin: -15px 0px 0px -120px;">Total Telemedicine Appointment</div>
                </div>

                <div class="container5"><i class='bx bx-plus-medical med'></i>
                    <?php
                    include 'connection.php';

                    $sql = "SELECT COUNT(`type`) AS physical_count FROM `appointments_details` WHERE `type` = 'Physical Visit'";
                    $result = mysqli_query($connect, $sql);

                    if (!$result) {
                        die("Connection Failed: " . mysqli_connect_error());
                    }

                    if (mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                    ?>

                        <table style="margin: 70px 170px 0px 0px;font-size: 24px;">
                            <tr>
                                <th style="background: transparent;border: none"><?php echo $row['physical_count']; ?></th>
                            </tr>
                        </table>
                    <?php

                    } else {
                        echo "No data Found!";
                    }
                    mysqli_close($connect);
                    ?>
                    <div style="margin:-5px 0px 0px -300px;padding: 0px 0px 0px 0px;">Total Physical
                        <br>Site Appointment
                    </div>

                </div>

                <div class="container2"><i class='bx bxs-capsule cap'></i>
                    <?php
                    include 'connection.php';

                    $sql = "SELECT symptoms, COUNT(*) AS total
                    FROM complaints
                    GROUP BY symptoms
                    ORDER BY total DESC
                    LIMIT 1;";
                    $result = mysqli_query($connect, $sql);

                    if (!$result) {
                        die("Connection Failed: " . mysqli_connect_error());
                    }

                    if (mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                    ?>

                        <table style="margin: 75px 400px 5px -20px; font-size: 12px;">
                            <tr style="margin: 0px 0px 0px 0px">
                                <th style="background: transparent;border:none;"><?php echo $row['total']; ?></th>
                                <td style="background: transparent;border:none;font-size:12px;margin: 0px 0px 0px 0px"><?php echo $row['symptoms']; ?></td>
                            </tr>
                        </table>
                        <div style="margin:-5px 60px 0px -550px;">Most Common <br> Diagnosis</div>
                    <?php

                    } else {
                        echo "No data Found!";
                    }
                    mysqli_close($connect);
                    ?>

                </div>

                <div class="container3"><i class='bx bxs-edit-alt pen'></i>
                    <?php
                    include 'connection.php';

                    $sql = "SELECT COUNT(`status`) AS approve_count FROM `appointments_details` WHERE `status` LIKE'%APPROVED%'";
                    $result = mysqli_query($connect, $sql);

                    if (!$result) {
                        die("Connection Failed: " . mysqli_connect_error());
                    }

                    if (mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                    ?>

                        <table style="margin: 70px 0px 0px 0px;font-size: 24px;">
                            <tr>

                                <th style="background: transparent;border: none"><?php echo $row['approve_count']; ?></th>
                            </tr>
                        </table>
                    <?php

                    } else {
                        echo "No data Found!";
                    }
                    mysqli_close($connect);
                    ?>
                    <div style="margin:-20px 0px 0px -120px;">Approved Appointment</div>

                </div>

                <div class="container4"><i class='bx bx-book-open str'></i>
                    <?php
                    include 'connection.php';

                    $sql = "SELECT COUNT(`status`) AS pen_count FROM `appointments_details` WHERE `status` = 'PENDING'";
                    $result = mysqli_query($connect, $sql);

                    if (!$result) {
                        die("Connection Failed: " . mysqli_connect_error());
                    }

                    if (mysqli_num_rows($result) > 0) {
                        $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                    ?>

                        <table style="margin: 70px 0px 0px 0px;font-size: 24px;">
                            <tr>
                                <th style="background: transparent;border: none"><?php echo $row['pen_count']; ?></th>
                            </tr>
                        </table>
                    <?php

                    } else {
                        echo "No data Found!";
                    }
                    mysqli_close($connect);
                    ?>
                    <div style="margin:-20px 0px 0px -120px;">Pending Appointment</div>
                </div>
            </div>



            <div class="border4">
                <button onclick="showPopup()" style="margin: -80px 0px 0px 1200px; position: absolute; border: none; background: #133E87; color: white;
            padding: 15px 15px 15px 15px; border-radius: 10px;">
                    SHOW DIAGNOSIS</button>

                <div id="popupMessage" style="
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: #fff;
    padding: 20px 30px;
    width: 80%;
    height: 80%;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    z-index: 9999;
    overflow: auto;
">
                    <div style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: center;">

                        <div style="
            border: 1px solid #ffff;
            background: #7080905C;
            width: 170px;
            height: 107px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;"><i class="fa-solid fa-temperature-arrow-up" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>
                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Fever'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Fever
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -35px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>


                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-head-side-cough" style="font-size:20px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>
                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Cough'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Cough
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -35px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-temperature-arrow-down" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Cold'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Cold
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -35px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>
                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-head-side-virus" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>
                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Headache'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Headache
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -25px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-head-side-cough-slash" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>
                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Sore Throat'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Sore Throat
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -10px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-user-injured" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>
                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Stomach Pain'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Stomach Pain
                                        </td>
                                    </tr>
                                    <div style="margin: 5px 0px 0px 17px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-person-running" style="font-size:20px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>
                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Diarrhea'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Diarrhea
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -35px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-face-tired" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Vomiting'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Vomiting
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -35px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C;width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-bacteria" style="font-size:20px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>
                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Skin Rash'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Skin Rash
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -10 px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-ear-listen" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Ear Pain'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Ear Pain
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -35px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C;width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-tint" style="font-size:20px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>
                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Eye Redness'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Eye Redness
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -10px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-person-dots-from-line" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Body Pain'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Body Pain
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -10px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-face-tired" style="font-size:20px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>
                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Fatigue'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Fatigue
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -35px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-lungs" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Difficulty Breathing'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Difficulty Breathing
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -10px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C;width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-face-dizzy" style="font-size:20px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>
                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Dizziness'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Dizziness
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -35px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-face-meh" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Nausea'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Nausea
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -35px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C;width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-heart-pulse" style="font-size:20px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>
                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Chest Pain'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Chest Pain
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -20px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-tooth" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Toothache'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Toothache
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -20px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-viruses" style="font-size:20px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>
                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Itching'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Itching
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -35px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-plate-wheat" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Loss of Appetite'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Loss of Appetite
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -25px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>

                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-face-sad-tear" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Crying Excessively'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Crying Excessively
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -10px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>
                        <div style="border: 1px solid #ffff; background: #7080905C;width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-baby" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Poor Feeding'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Poor Feeding
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -10px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>
                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-thermometer-full" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'High Temperature in Infant'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            High Temperature in Infant
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -5px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>
                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-head-side-cough" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Vomiting After feeding'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Vomiting After feeding
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -10px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>
                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-hand-sparkles" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Diaper Rash'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Diaper Rash
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -10px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>
                        <div style="border: 1px solid #ffff; background: #7080905C;width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-heart" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'High Blood Pressure'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            High Blood Pressure
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -30px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>
                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-person-praying" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Joint Pain'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Joint Pain
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -30px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>
                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px;border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-heart-pulse" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Swelling'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Swelling
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -30px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>
                        <div style="border: 1px solid #ffff; background: #7080905C;width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                            <i class="fa-solid fa-glasses" style="font-size:24px; margin: 0px 0px 0px 10px; border: 5px solid black;padding: 15px 12px 15px 14px;border-radius: 30px"></i>

                            <?php
                            include 'connection.php';

                            $sql = "SELECT COUNT(`symptoms`) AS pen_count FROM `complaints` WHERE `symptoms` = 'Blured Vision'";
                            $result = mysqli_query($connect, $sql);

                            if (!$result) {
                                die("Connection Failed: " . mysqli_connect_error());
                            }

                            if (mysqli_num_rows($result) > 0) {
                                $row = mysqli_fetch_assoc($result); // Get the row as an associative array
                            ?>

                                <table style="font-size: 24px;">
                                    <tr style="margin: 0px 0px 0px -100px">
                                        <td style="border: none;background: transparent;">
                                            Blured Vision
                                        </td>
                                    </tr>
                                    <div style="margin: 0px 0px 0px -8px">
                                        <tr>
                                            <th style="background: transparent;border: none;"><?php echo $row['pen_count']; ?></th>
                                        </tr>
                                    </div>
                                </table>
                            <?php

                            } else {
                                echo "No data Found!";
                            }
                            mysqli_close($connect);
                            ?>
                        </div>
                        <div style="border: 1px solid #ffff; background: #7080905C; width: 170px; height: 107px; border-radius: 8px; display: flex; align-items: center; justify-content: center; ">
                        </div>

                        <!-- ...continue to Container 30 -->
                    </div>

                    <button onclick="closePopup()" style="
        margin-top: 15px;
        padding: 8px 16px;
        background-color: #133E87;
        color: white;
        border: none;
        border-radius: 6px;
        display: block;
        margin-left: auto;
        margin-right: auto;
        cursor: pointer;
    ">Close</button>
                </div>

                <script>
                    function showPopup() {
                        document.getElementById('popupMessage').style.display = 'block';
                    }

                    function closePopup() {
                        document.getElementById('popupMessage').style.display = 'none';
                    }
                </script>


                <div class="border1">
                    <i class='bx bx-time time'></i> Upcoming Appointment
                    <a href="admin.php#patient"> <button class="button">VIEW ALL</button></a>
                    <br><br>
                    <div style="border-top: 2px solid var(--color2);word-spacing: 200px;">
                        <br>
                        <strong>Patient_Details Appointment Complaint Prescription</strong>
                        <div class="border3">
                            <br>
                            Showing_Details
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="patient" class="pat section-content">
            <nav class="navi">
                <div class="container">Patient Records</div>
            </nav>

            <?php
            include 'connection.php';

            // Search functionality
            $search = isset($_GET['search']) ? mysqli_real_escape_string($connect, $_GET['search']) : '';

            // Fetch all patient data with search
            $sql = "SELECT * FROM `patient_information`";
            if (!empty($search)) {
                $sql .= " WHERE F_name LIKE '%$search%' 
                         OR L_name LIKE '%$search%' 
                         OR ID LIKE '%$search%' 
                         OR Email LIKE '%$search%' 
                         OR Contact_Number LIKE '%$search%'";
            }
            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Connection Failed: " . mysqli_connect_error());
            }
            ?>

            <!-- Display patient data -->
            <div class="container8">

                <!-- Search Form -->
                <form method="GET" action="#patient" class="search-form">
                    <input type="text" name="search" placeholder="Search patient..." class="search-input" value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="search-button">Search</button>
                    <a href="admin_reg.php" style="text-decoration: none; display: inline-block; margin-left: 10px;">
                        <button type="button" style="padding: 10px; background-color: #0F214D; width: 100px; border-radius: 5px; color: #ffff; margin: 0px; border: none; cursor: pointer;"
                            onmouseover="this.style.background='var(--hover-color)';"
                            onmouseout="this.style.background='#0F214D';">
                            + Add
                        </button>
                    </a>
                </form>


                <?php if (mysqli_num_rows($result) > 0): ?>
                    <table border="1" class="container7">
                        <tr class="container9" style="border: none">
                            <th>#</th>
                            <th>Firstname</th>
                            <th>Lastname</th>
                            <th>Age</th>
                            <th>Sex</th>
                            <th>Date of Birth</th>
                            <th>Address</th>
                            <th>Contact Number</th>
                            <th>Email</th>
                            <th colspan="2">Action</th>
                        </tr>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="container10">
                                <td><?php echo $row['ID']; ?></td>
                                <td><?php echo $row['F_name']; ?></td>
                                <td><?php echo $row['L_name']; ?></td>
                                <td><?php echo $row['Age']; ?></td>
                                <td><?php echo $row['Sex']; ?></td>
                                <td><?php echo $row['Date_Birth']; ?></td>
                                <td><?php echo $row['Address']; ?></td>
                                <td><?php echo $row['Contact_Number']; ?></td>
                                <td><?php echo $row['Email']; ?></td>
                                <td><a href="edit.php?id=<?php echo $row['ID']; ?>"><button class="edit">Update</button></a></td>
                                <td><a href="delete.php?id_delete=<?php echo $row['ID']; ?>"><button class="delete">Delete</button></a></td>
                            </tr>
                        <?php endwhile; ?>
                    </table>
                <?php else: ?>
                    <div style="padding: 20px; text-align: center;">
                        No patient data available.
                    </div>
                <?php endif; ?>
            </div>

            <?php
            mysqli_close($connect);
            ?>

            <!-- Patient content -->
        </section>


        <!-- ==========================================APPOINTMENT========================================================================== -->



        <section id="appointment" class="app section-content">
            <nav class="navi">
                <div class="container">Appointments</div>
            </nav>

            <?php
            include 'connection.php';

            // Search functionality
            $search = isset($_GET['search_appointment']) ? mysqli_real_escape_string($connect, $_GET['search_appointment']) : '';

            $sql = "SELECT `ID`, `date`, TIME_FORMAT(`time`, '%h:%i %p') as time, `type`, `status` FROM `appointments_details` 
            WHERE type= 'Telemedicine'";

            // Add search condition if search term exists
            if (!empty($search)) {
                $sql .= " AND (
                    CAST(ID AS CHAR) LIKE '%$search%' 
                    OR date LIKE '%$search%' 
                    OR time LIKE '%$search%' 
                    OR status LIKE '%$search%'
                )";
            }

            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Connection Failed: " . mysqli_connect_error());
            }

            if (mysqli_num_rows($result) > 0) {
            ?>
                <div style="background: var(--color); padding: 20px; width: 100%; height: 300px; overflow: scroll; margin: 0px 0px 20px 0px;">
                    <!-- Search Form -->
                    <form method="GET" action="#appointment" class="search-form" style="margin-bottom: 20px; margin-left: 45px;">
                        <input type="text" name="search_appointment" placeholder="Search appointments..." class="search-input" value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="search-button">Search</button>

                    </form>

                    <table border="1" style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color1);color: var(--color);">
                            <th colspan="10" style="color: rgb(0 0 0);border: none; padding: 10px; text-align: center">TELEMEDICINE</th>

                        </tr>
                        <tr style="background: var(--color2); border: none">

                            <th style="border: none; padding: 10px; text-align: left;">#</th>
                            <th style="border: none; padding: 10px; text-align: left;">Data</th>
                            <th style="border: none; padding: 10px; text-align: left;">Time</th>
                            <th style="border: none; padding: 10px; text-align: left;">Type</th>
                            <th style="border: none; padding: 10px; text-align: left;">Status</th>
                            <th style="border: none; padding: 10px; text-align: left;" colspan="5">ACTION</th>

                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>

                            <tr style="border: none; border-top: 1px solid #7080905c; border-bottom: 1px solid #7080905c;">
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['ID']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['date']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['time']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['type']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['status']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="edit1.php?id=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = '#FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="delete1.php?id_delete=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background:#007BFF;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#007bffa7'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = '#007BFF';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">DELETE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="doc_approve.php?ID=<?php echo $row['ID'] ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background:rgb(83, 145, 72);
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = 'rgba(53, 95, 46, 0.4)145, 72)'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = 'rgb(83, 145, 72)';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">APPROVE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="resched.php?id_sched=<?php echo $row['ID'] ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background:rgb(147, 159, 152);
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = 'rgba(147, 159, 152, 0.6)'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = 'rgb(147, 159, 152)';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">RESCHEDULE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="reject.php?id_reject=<?php echo $row['ID'] ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #DC3545;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = 'rgba(220, 53, 70, 0.69)'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = ' #DC3545';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">REJECT</button></a></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </table>
                </div>
            <?php
            } else {
                echo "No Data Found!";
            }
            mysqli_close($connect);
            ?>



            <!-- =========================================PHYSICAL VISIT=========================================================================================== -->
            <?php
            include 'connection.php';

            $sql = "SELECT `ID`, `date`, TIME_FORMAT(`time`, '%h:%i %p') as time, `type`, `status` FROM `appointments_details` 
            WHERE type= 'Physical Visit'";

            // Handle search functionality
            if (isset($_POST['physical_submit'])) {
                $search = mysqli_real_escape_string($connect, $_POST['physical_search']);
                $sql = "SELECT `ID`, `date`, TIME_FORMAT(`time`, '%h:%i %p') as time, `type`, `status` FROM `appointments_details` 
                WHERE type= 'Physical Visit' AND (
                    ID LIKE '%$search%' OR 
                    date LIKE '%$search%' OR 
                    time LIKE '%$search%' OR 
                    status LIKE '%$search%'
                )";
            }

            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Connection Failed: " . mysqli_connect_error());
            }

            if (mysqli_num_rows($result) > 0) {
            ?>
                <div style=" background: var(--color);
                    padding: 30px;
                    width: 100%;
                    height: 300px;
                    overflow-y: auto;">
                    <form method="POST" action="" name="physical_search_form">
                        <div style="display: flex; gap: 10px; margin-bottom: 20px; margin-left: 45px;">
                            <input type="text" name="physical_search" placeholder="Search Physical Visit..." style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 300px;">
                            <button type="submit" name="physical_submit" style="padding: 8px 15px; background:  #0F214D; color: var(--color); border: none; border-radius: 4px; cursor: pointer;">Search</button>
                        </div>
                    </form>
                    <table border="1" style="border: none; border-collapse: collapse; width: 94%; margin: 0px 0px 0px 45px;">
                        <tr style="background: var(--color1); color: var(--color)">
                            <th colspan="10" style="border: none; padding: 10px; text-align: center;color: rgb(0 0 0);">PHYSICAL VISIT</th>
                        </tr>
                        <tr style="background: var(--color2);">
                            <th style="border: none; padding: 10px; text-align: left;">#</th>
                            <th style="border: none; padding: 10px; text-align: left;">Data</th>
                            <th style="border: none; padding: 10px; text-align: left;">Time</th>
                            <th style="border: none; padding: 10px; text-align: left;">Type</th>
                            <th style="border: none; padding: 10px; text-align: left;">Status</th>
                            <th style="border: none; padding: 10px; text-align: left;" colspan="5">ACTION</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr style="border: none; border-top: 1px solid #7080905c; border-bottom: 1px solid #7080905c;">
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['ID']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['date']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['time']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['type']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['status']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="edit1.php?id=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background:#FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = '#FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="delete1.php?id_delete=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #007BFF ;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#007bffa7'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = '#007BFF ';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">DELETE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="approve.php?ID=<?php echo $row['ID'] ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: rgb(83, 145, 72);
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = 'rgba(53, 95, 46, 0.4)145, 72)'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = 'rgb(83, 145, 72)';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">APPROVE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="resched.php?id_sched=<?php echo $row['ID'] ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background:rgb(147, 159, 152);
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = 'rgba(147, 159, 152, 0.6)'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = 'rgb(147, 159, 152)';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">RESCHEDULE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="reject.php?id_reject=<?php echo $row['ID'] ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #DC3545;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = 'rgba(220, 53, 70, 0.69)'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = '#DC3545';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">REJECT</button></a></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </table>
                </div>
            <?php
            } else {
                echo "No Data Found!";
            }
            mysqli_close($connect);
            ?>
            <!-- Appointment content -->
        </section>

        <section id="complaints" class="comp section-content">
            <nav class="navi">
                <div class="container">Complaints</div>
            </nav>
            <?php
            include 'connection.php';

            $sql = "SELECT * FROM `complaints`";

            // Handle search functionality for Complaints
            if (isset($_POST['complaints_submit'])) {
                $search = mysqli_real_escape_string($connect, $_POST['complaints_search']);
                $sql = "SELECT * FROM `complaints` WHERE 
                    ID LIKE '%$search%' OR 
                    symptoms LIKE '%$search%' OR 
                    duration LIKE '%$search%' OR 
                    severity LIKE '%$search%'";
            }

            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Connection Failed: " . mysqli_connect_error());
            }

            if (mysqli_num_rows($result) > 0) {
            ?>
                <div style=" background: var(--color);
                padding: 30px;
                width: 100%;
                    height: 90%;
                overflow-y: auto;">
                    <form method="POST" action="admin.php#complaints" name="complaints_search_form">
                        <div style="display: flex; gap: 10px; margin-bottom: 20px; margin-left: 45px;">
                            <input type="text" name="complaints_search" placeholder="Search Complaints..." style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 300px;">
                            <button type="submit" name="complaints_submit" style="padding: 8px 15px; background: #0F214D; color: var(--color); border: none; border-radius: 4px; cursor: pointer;">Search</button>
                        </div>
                    </form>
                    <table border="1" style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color2);">
                            <th style="border: none; padding: 10px; text-align: left;">#</th>
                            <th style="border: none; padding: 10px; text-align: left;">Primary Cause</th>
                            <th style="border: none; padding: 10px; text-align: left;">Symptoms</th>
                            <th style="border: none; padding: 10px; text-align: left;">Duration</th>
                            <th style="border: none; padding: 10px; text-align: left;">Severity</th>
                            <th style="border: none; padding: 10px; text-align: left;" colspan="2">ACTION</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr style="border: none; border-top: 1px solid #7080905c; border-bottom: 1px solid #7080905c;">
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['ID']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['cause']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['symptoms']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['duration']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['severity']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="edit2.php?id=<?php echo $row['ID']; ?>"><button style="border: none;
                            background-color: transparent; 
                            cursor: pointer;
                            background: #FFC107;
                            padding: 6px;
                            cursor: pointer;
                            border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = '#FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="delete2.php?id_delete=<?php echo $row['ID']; ?>"><button style="border: none;
                            background-color: transparent; 
                            cursor: pointer;
                                background:#007BFF;
                            padding: 6px;
                            cursor: pointer;
                            border-radius: 2px;"
                                            onmouseover="this.style.background = '#007bffa7'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = '#007BFF';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">DELETE</button></a></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </table>
                </div>
            <?php
            } else {
                echo "No Record Found!";
            }
            mysqli_close($connect);
            ?>
            <!-- Complaints content -->
        </section>

        <section id="prescription" class="pres section-content">
            <nav class="navi">
                <div class="container">Prescriptions</div>
            </nav>
            <?php
            include 'connection.php';

            // Search functionality
            $search_prescription = isset($_GET['search_prescription']) ? mysqli_real_escape_string($connect, $_GET['search_prescription']) : '';

            $sql = "SELECT * FROM `prescriptions`";

            // Add search condition if search term exists
            if (!empty($search_prescription)) {
                $sql .= " WHERE 
                    CAST(id AS CHAR) LIKE '%$search_prescription%' 
                    OR medicine_name LIKE '%$search_prescription%' 
                    OR dosage LIKE '%$search_prescription%' 
                    OR frequency LIKE '%$search_prescription%' 
                    OR duration LIKE '%$search_prescription%' 
                    OR instructions LIKE '%$search_prescription%'";
            }

            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Connection Failed: " . mysqli_connect_error());
            }

            if (mysqli_num_rows($result) > 0) {
            ?>
                <div style=" background: var(--color);
                    padding: 30px;
                    width: 100%;
                    height: 650px;
                    overflow: scroll;
                    margin: 0px 0px 20px 0px;">
                    <!-- Search Form -->
                    <form method="GET" action="#prescription" style="margin-bottom: 20px; margin-left: 45px;">
                        <div style="display: flex; gap: 10px;">
                            <input type="text" name="search_prescription" placeholder="Search prescription..." style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 300px;" value="<?php echo isset($_GET['search_prescription']) ? htmlspecialchars($_GET['search_prescription']) : ''; ?>">
                            <button type="submit" style="padding: 8px 15px; background: #0F214D; color: var(--color); border: none; border-radius: 4px; cursor: pointer;">Search</button>
                        </div>
                    </form>

                    <table border="1" style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color2);">
                            <th style="border: none; padding: 10px; text-align: left;">#</th>
                            <th style="border: none; padding: 10px; text-align: left;">Medicine</th>
                            <th style="border: none; padding: 10px; text-align: left;">Dosage</th>
                            <th style="border: none; padding: 10px; text-align: left;">Frequency</th>
                            <th style="border: none; padding: 10px; text-align: left;">Duration</th>
                            <th style="border: none; padding: 10px; text-align: left;">Instruction</th>
                            <th style="border: none; padding: 10px; text-align: left;" colspan="2">ACTION</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr style="border: none; border-top: 1px solid #7080905c; border-bottom: 1px solid #7080905c;">
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['id']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['medicine_name']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['dosage']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['frequency']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['duration']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['instructions']; ?></td>

                                <td style="border: none; padding: 10px; text-align: left;"><a href="edit3.php?id=<?php echo $row['id']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';;"
                                            onmouseout="this.style.background = ' #FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="delete3.php?id_delete=<?php echo $row['id']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #007BFF;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#007bffa7'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = ':#007BFF';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">DELETE</button></a></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </table>
                </div>
            <?php
            } else {
                echo "No Record Found!";
            }
            mysqli_close($connect);
            ?>
            <!-- Prescription content -->
        </section>



        <section id="user" class="re section-content">
            <nav class="navi">
                <div class="container">User</div>
            </nav>
            <?php
            include 'connection.php';

            $sql = "SELECT * FROM `registration`";
            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Connection Failed: " . mysqli_connect_error());
            }
            if (mysqli_num_rows($result) > 0) {
            ?>

                <div style=" background: var(--color);
                    padding: 30px;
                    width: 100%;
                    height: 650px;
                    overflow: scroll;
                    ">
                    <table style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color2);">
                            <th style="border: none; padding: 10px; text-align: left;">#</th>
                            <th style="border: none; padding: 10px; text-align: left;">Username</th>
                            <th style="border: none; padding: 10px; text-align: left;">Password</th>
                            <th style="border: none; padding: 10px; text-align: left;">Email</th>
                            <th style="border: none; padding: 10px; text-align: left;" colspan="2">ACTION</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr style="border: none; border-top: 1px solid #7080905c; border-bottom: 1px solid #7080905c;">
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['ID']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['username']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['password']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['email']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="edit9.php?id=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';;"
                                            onmouseout="this.style.background = ' #FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="delete9.php?id_delete=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #007BFF;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#007bffa7'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = ':#007BFF';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">DELETE</button></a></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </table>
                </div>
            <?php
            } else {
                echo "No data found!!";
            }
            mysqli_close($connect)
            ?>
            </div>
        </section>

        <!-- ===================================================================================================================================== -->

        <section id="doctor" class="re section-content">
            <nav class="navi">
                <div class="container">Doctor</div>
            </nav>

            <?php
            include 'connection.php';

            $sql = "SELECT * FROM `doctor_details`";
            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Connection Failed: " . mysqli_connect_error());
            }
            if (mysqli_num_rows($result) > 0) {
            ?>

                <div style=" background: var(--color);
                    padding: 30px;
                    width: 47%;
                    height: 650px;
                    overflow: scroll;
                    ">
                    <a href="admin_doc.php" style="text-decoration: none; display: inline-block; margin-left: 10px;">
                        <button type="button" style="padding: 10px; background-color: #0F214D; width: 100px; border-radius: 5px; color: #ffff; margin: 0px 0px 0px 32px; border: none; cursor: pointer;"
                            onmouseover="this.style.background='var(--hover-color)';"
                            onmouseout="this.style.background='#0F214D';">
                            + Add
                        </button>
                    </a>
                    <table style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color2);">
                            <th style="border: none; padding: 10px; text-align: left;">#</th>
                            <th style="border: none; padding: 10px; text-align: left;">First Name</th>
                            <th style="border: none; padding: 10px; text-align: left;">Last Name </th>
                            <th style="border: none; padding: 10px; text-align: left;">Email</th>
                            <th style="border: none; padding: 10px; text-align: left;">Contact</th>
                            <th style="border: none; padding: 10px; text-align: left;">Specialization</th>
                            <th style="border: none; padding: 10px; text-align: left;">License #</th>
                            <th style="border: none; padding: 10px; text-align: left;" colspan="2">ACTION</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr style="border: none; border-top: 1px solid #7080905c; border-bottom: 1px solid #7080905c;">
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['ID']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['F_name']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['L_name']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['Email']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['Contact']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['Specialization']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['License_no.']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="edit7.php?id=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';;"
                                            onmouseout="this.style.background = ' #FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="delete7.php?id_delete=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #007BFF;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#007bffa7'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = ':#007BFF';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">DELETE</button></a></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </table>
                </div>
            <?php
            } else {
                echo "No data found!!";
            }
            mysqli_close($connect)
            ?>
            </div>


            <!-- ===================================================================================================================================== -->


            <?php
            include 'connection.php';

            $sql = "SELECT * FROM `doctor_registration`";
            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Connection Failed: " . mysqli_connect_error());
            }
            if (mysqli_num_rows($result) > 0) {
            ?>

                <div style=" background: var(--color);
                    padding: 30px;
                    width: 50%;
                    height: 650px;
                    overflow: scroll;
                    margin: -650px 0px 0px 710px;
                    ">
                    <table style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color2);">
                            <th style="border: none; padding: 10px; text-align: left;">#</th>
                            <th style="border: none; padding: 10px; text-align: left;">Username</th>
                            <th style="border: none; padding: 10px; text-align: left;">Password</th>
                            <th style="border: none; padding: 10px; text-align: left;" colspan="2">ACTION</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr style="border: none; border-top: 1px solid #7080905c; border-bottom: 1px solid #7080905c;">
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['ID']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['username']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['password']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="edit8.php?id=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';;"
                                            onmouseout="this.style.background = ' #FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>

                                <td style="border: none; padding: 10px; text-align: left;"><a href="delete8.php?id_delete=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #007BFF;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#007bffa7'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = ':#007BFF';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">DELETE</button></a></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </table>
                </div>
            <?php
            } else {
                echo "No data found!!";
            }
            mysqli_close($connect)
            ?>
            </div>

        </section>

        <!-- Terms & Condition -->
        <section id="terms" class="term section-content">
            <nav class="navi">
                <div class="container">Terms & Condition</div>
            </nav>
            <div class="terma">
                <div class="terms2">
                    <br>
                    <strong>Terms and Conditions</strong><br>
                    Child Health Appointment Booking and Medical Information System <strong>(CHABS)</strong><br><br>
                    <strong>Disclaimer</strong><br>
                    CHABS is not meant for treating emergency cases. For emergencies, one ought to proceed to the nearest hospital or ring emergency numbers.<br><br>

                    <strong>Scope of Services</strong><br>
                    CHABS allows booking appointments and teleconsultation, but it does not directly dispense any treatments.<br><br>

                    <strong>Consent and Agreement</strong><br>
                    If utilizing CHABS, one is consenting to their terms. Consent for data processing may be revoked at any stage.<br><br>

                    <strong>Service Charges</strong><br>
                    Service charges will be made clear. Parents or guardians shall bear the cost of charges incurred.<br><br>

                    <strong>Limitations of Telemedicine</strong><br>
                    There are instances where a physical appearance may be required for follow-ups after consultation;<br>
                    A teleconsultation may be disrupted due to internet issues;<br>
                    Medical advice will be offered based on available information.<br><br>

                    <strong>Acknowledgments</strong><br>
                    Signing or using the system signifies acknowledgment and acceptance of these terms for telemedicine services with CHABS.
                </div>
            </div>


        </section>

        <!-- Privacy & Policy -->
        <section id="privacy" class="pri section-content">
            <nav class="navi">
                <div class="container">Privacy & Policy</div>
            </nav>
            <div class="terma">
                <div class="terms2">
                    <strong>Privacy Policy</strong> <br>
                    Child Health Appointment Booking and Medical Information System. <br><br>

                    <strong>Introduction</strong><br>
                    CHABS follows every pertinent provision of the <strong>Data Privacy Act of 2012</strong> and continues to act in conformity with the terms of other laws related to personal private data. We will honor personal data as being properly secured.<br><br>

                    <strong>Coverage</strong><br>
                    It covers how CHABS handles personal data collected from the appointment booking and medical information systems: online and in the clinic. It may be updated to reflect changes in regulations or operations.
                    <br><br>
                    <strong>Definitions</strong><br>
                    <strong>Anonymization:</strong> The process of making data untraceable through the removal of identifiers.
                    <br>
                    <strong>Consent:</strong> A voluntary agreement for the processing of personal data.
                    <br>
                    <strong>Data subject:</strong> An individual from whom the data is gathered.
                    <br>
                    <strong>Data sharing:</strong> Allocation or transfer of data to third parties.
                    <br>
                    <strong>Processing:</strong> Any activity carried out on data.
                    <br>
                    <strong>Personal data:</strong> Identifiable information like name or history.
                    <br>
                    <strong>Sensitive personal information:</strong> Health records; genetics and so on.
                    <br>
                    <strong>Data Obtained Personal:</strong> Name, address, contact numbers, ID number; Medical: History, diagnostics, treatments; Appointments: Date, time, the reason of payment: Card or electronic transactions; Online activity: IP address, browsing behavior.
                    <br><br>

                    Purpose of Data Collection
                    Book appointments <br>
                    Maintain, update medical records <br>
                    Legal obligations <br>
                    Data Sharing <br>
                    No selling of data.
                    <br><br>The only following ways it can be shared are:<br><br>
                    With authorized healthcare providers <br>
                    Third-party service provider as required <br><br>
                    As required by law, or in line with public safety <br>
                    Data Subject Rights <br>
                    Right to be informed <br>
                    Right to access and correct data <br>
                    Right to object or withdraw consent <br>
                    Right to Erase or Transfer Data <br><br>

                    <strong>Data Retention and Disposal </strong><br>
                    Data will be kept only for the time necessary. Shredding physical documents and securely deleting digital files complete the disposal.
                    <br><br>
                    <strong>Data Security</strong><br>
                    Our data safety is ensured through encryption, access controls, and regular audits, with breach protocols in place.
                    <br><br>
                    <strong>Secrecy </strong><br>
                    Only authorized clinic personnel have access to personal medical pay data. For research purposes, data will be rendered de-identified.
                    <br><br>
                    <strong>Telemedicine Risks </strong><br>
                    Online consultations do not do justice to a person's experience of visiting a face-to-face consultation. Technical issues can happen.
                    <br><br>
                    <strong>Recording and Protection </strong><br>
                    Recording teleconsultations is not permitted unless prior approval is granted. Violation can lead to legal action or suspension of the services.
                </div>
            </div>
        </section>








        <!--============================================================================================================================================================================================================================================================================================================================================== -->

        <section id="records" class="pri section-content">
            <nav class="navi">
                <div class="container">PATIENT RECORD (Physical Visit)</div>
            </nav>
            <div class="terma">

                <label for="year" style="margin: 0px 0px 0px 105px">Year:</label>
                <select id="year" onchange="showMonth()" style="width: 80%; padding: 10px 20px;margin: 10px 0px 0px 0px">
                    <option value="">Select Year</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                    <option value="2027">2027</option>
                    <option value="2027">2028</option>
                    <option value="2027">2029</option>
                    <option value="2027">2030</option>

                    <!-- Add more years as needed -->
                </select>

                <div id="month-container">
                    <label for="month" style="margin: 0px 0px 0px 105px">Month:</label>
                    <select id="month" onchange="showMessage()" style="width: 79.3%; padding: 10px 20px;margin: 10px 0px 0px 0px">
                        <option value="">Select Month</option>
                        <option value="JAN">JAN</option>
                        <option value="FEB">FEB</option>
                        <option value="MAR">MAR</option>
                        <option value="APR">APR</option>
                        <option value="MAY">MAY</option>
                        <option value="JUN">JUN</option>
                        <option value="JUL">JUL</option>
                        <option value="AUG">AUG</option>
                        <option value="SEP">SEP</option>
                        <option value="OCT">OCT</option>
                        <option value="NOV">NOV</option>
                        <option value="DEC">DEC</option>
                    </select>
                </div>

                <div id="message"></div>

                <script>
                    function showMonth() {
                        const year = document.getElementById("year").value;
                        document.getElementById("month-container").style.display = year ? "block" : "none";
                        document.getElementById("message").innerHTML = "";
                    }

                    function showMessage() {
                        const year = document.getElementById("year").value;
                        const month = document.getElementById("month").value;
                        const messageDiv = document.getElementById("message");

                        if (year && month) {
                            messageDiv.innerHTML = "Loading...";
                            const filePath = `history_records/${year}_${month}.php`;

                            fetch(filePath)
                                .then(response => {
                                    if (!response.ok) throw new Error("File not found");
                                    return response.text();
                                })
                                .then(data => {
                                    messageDiv.innerHTML = data;
                                })
                                .catch(error => {
                                    messageDiv.innerHTML = "<p style='margin: 200px 0px 0px 550px; font-size: 18px'>No records available for the selected month.</p>";
                                    console.error(error);
                                });
                        } else {
                            messageDiv.innerHTML = "";
                        }
                    }
                </script>
            </div>
        </section>







        <section id="records1" class="pri section-content">
            <nav class="navi">
                <div class="container">PATIENT RECORD (Telemedicine)</div>
            </nav>
            <div class="terma">

                <label for="year1" style="margin: 0px 0px 0px 105px">Year:</label>
                <select id="year1" onchange="showMonth1()" style="width: 80%; padding: 10px 20px;margin: 10px 0px 0px 0px">
                    <option value="">Select Year</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                    <option value="2027">2027</option>
                    <option value="2028">2028</option>
                    <option value="2029">2029</option>
                    <option value="2030">2030</option>
                </select>

                <div id="month-container1" style="display: none;">
                    <label for="month1" style="margin: 0px 0px 0px 105px">Month:</label>
                    <select id="month1" onchange="showMessage1()" style="width: 79.3%; padding: 10px 20px;margin: 10px 0px 0px 0px">
                        <option value="">Select Month</option>
                        <option value="JAN">JAN</option>
                        <option value="FEB">FEB</option>
                        <option value="MAR">MAR</option>
                        <option value="APR">APR</option>
                        <option value="MAY">MAY</option>
                        <option value="JUN">JUN</option>
                        <option value="JUL">JUL</option>
                        <option value="AUG">AUG</option>
                        <option value="SEP">SEP</option>
                        <option value="OCT">OCT</option>
                        <option value="NOV">NOV</option>
                        <option value="DEC">DEC</option>
                    </select>
                </div>

                <div id="message1"></div>

                <script>
                    function showMonth1() {
                        const year = document.getElementById("year1").value;
                        document.getElementById("month-container1").style.display = year ? "block" : "none";
                        document.getElementById("message1").innerHTML = "";
                    }

                    function showMessage1() {
                        const year1 = document.getElementById("year1").value;
                        const month1 = document.getElementById("month1").value;
                        const messageDiv1 = document.getElementById("message1");

                        if (year1 && month1) {
                            messageDiv1.innerHTML = "Loading...";
                            const filePath1 = `history_records1/${year1}_${month1}.php`;

                            fetch(filePath1)
                                .then(response => {
                                    if (!response.ok) throw new Error("File not found");
                                    return response.text();
                                })
                                .then(data1 => {
                                    messageDiv1.innerHTML = data1;
                                })
                                .catch(error => {
                                    messageDiv1.innerHTML = "<p style='margin: 200px 0px 0px 550px; font-size: 18px'>No records available for the selected month.</p>";

                                    console.error(error);
                                });
                        } else {
                            messageDiv1.innerHTML = "";
                        }
                    }
                </script>
            </div>
        </section>


        <!-- =========================================================================================================================================================================== -->
        <section id="reviews" class="re section-content">
            <nav class="navi">
                <div class="container">Reviews</div>
            </nav>

            <?php

            include 'connection.php';

            $sql = "SELECT * FROM `reviews`";
            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Connection Failed: " . mysqli_connect_error());
            }

            if (mysqli_num_rows($result) > 0) {
            ?>
                <div style=" background: var(--color);
                    padding: 30px;
                    width: 100%;
                    height: 100%;
                    overflow: scroll;
                    ">
                    <table border="1" style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color2);">
                            <th style="border: none; padding: 10px; text-align: left;">Name</th>
                            <th style="border: none; padding: 10px; text-align: left;">Age</th>
                            <th style="border: none; padding: 10px; text-align: left;">rate</th>
                            <th style="border: none; padding: 10px; text-align: left;">Feedback</th>
                            <th style="border: none; padding: 10px; text-align: left;" colspan="2">Action</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr style="border: none; border-top: 1px solid #7080905c; border-bottom: 1px solid #7080905c;">
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['name']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['age']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['rate']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['feedback']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="edit4.php?id=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';;"
                                            onmouseout="this.style.background = ' #FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="delete4.php?id_delete=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #007BFF;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#007bffa7'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = ':#007BFF';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">DELETE</button></a></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </table>
                </div>
            <?php
            } else {
                echo "No data found";
            }
            mysqli_close($connect);
            ?>
            <div>
                <div class="footer" style="margin: -40px 0px 0px 0px;">
                    <i class='bx bxl-gmail'></i>:chabs@gmail.com
                    <i class='bx bxs-phone'></i>:(+63)-938-290-7739<br><br>

                </div>
                <div class="footer8">
                    <i class='bx bx-current-location'></i>:A.Atega,Street,CabadbaranCity,Agusan,DelNorte
                    <i class='bx bxs-calendar'></i>:Mon-Fri|8am-5pm
                </div>
            </div>


            <div class="icons1">
                <div class="icons2">
                    Social Media <br><br>
                </div>
                <a href="https://www.facebook.com/"><i class='bx bxl-facebook-circle' style="color: var(--body-color);"
                        onmouseover="this.style.color='var(--hover-color)';"
                        onmouseout="this.style.color='var(--body-color)';"></i></a>
                <a href="https://www.instagram.com/"><i class='bx bxl-instagram ' style="color: var(--body-color);"
                        onmouseover="this.style.color='var(--hover-color)';"
                        onmouseout="this.style.color='var(--body-color)';"></i></a>
                <a href="https://x.com/"><i class='bx bxl-twitter ' style="color: var(--body-color);"
                        onmouseover="this.style.color='var(--hover-color)';"
                        onmouseout="this.style.color='var(--body-color)';"></i></a>
                <a href="https://mail.google.com/"><i class='bx bxl-google-plus ' style="color: var(--body-color);"
                        onmouseover="this.style.color='var(--hover-color)';"
                        onmouseout="this.style.color='var(--body-color)';"></i></a>
            </div>

            <div class="footer3">
                &copy; Child health Appointment Booking & Medical Information System, All Rights Reserved.
            </div>

        </section>

    </main>
    <script src="js/nav.js"></script>

</body>

</html>
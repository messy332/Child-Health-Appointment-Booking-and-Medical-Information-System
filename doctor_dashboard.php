<?php
session_start();

// Check if user is logged in as doctor
if (!isset($_SESSION['doctor_username'])) {
    header('Location: login.php');
    exit();
}

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
header("Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link rel="stylesheet" href="../clinic_system/css/nav.css">
    <link rel="icon" type="image/png" href="image/logo.png">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>doctor/dashboard</title>
    <script>
        // Prevent back button navigation
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function() {
            window.history.pushState(null, "", window.location.href);
        };

        // Check login status periodically
        function checkLogin() {
            fetch('check_session.php')
                .then(response => response.json())
                .then(data => {
                    if (!data.logged_in || data.role !== 'doctor') {
                        window.location.href = 'login.php';
                    }
                });
        }
        setInterval(checkLogin, 1000);

        // Prevent access to other role pages
        function preventOtherRoleAccess() {
            if (window.location.href.includes('admin.php') ||
                window.location.href.includes('patient_dashboard.php')) {
                window.location.href = 'doctor_dashboard.php';
            }
        }

        // Clear browser history on page load
        window.onload = function() {
            if (window.performance && window.performance.navigation.type === window.performance.navigation.TYPE_BACK_FORWARD) {
                window.location.href = 'doctor_dashboard.php';
            }
            preventOtherRoleAccess();
        };

        // Add event listener for page visibility changes
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                preventOtherRoleAccess();
            }
        });
    </script>
</head>

<body onload="preventOtherRoleAccess();" onpageshow="if (event.persisted) preventOtherRoleAccess();" onunload="">
    <nav class="sidenav close">
        <header>
            <div class="image-text">
                <span class="image">
                </span>

                <div style="margin: 0px 0px 0px 1000px">
                    <div>
                        <p>
                            <i class='bx bxs-circle' style="position: absolute; margin: 15px 0px 0px 320px;color: green; font-size: 12px"></i>
                            <i class='bx bxs-user icon' style="margin: 10px 0px 0px 340px; color: #ffff"></i>
                        <p style="color: #ffff; margin: -20px 0px 0px 380px"><?php echo $_SESSION['doctor_username']; ?></p>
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
                        <a href="#profile" class="link">
                            <i class='bx bx-user-circle icons'></i>
                            <span class="text nav-text">Edit Profile</span>
                        </a>
                    </li>
                </ul>
            </div>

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

            <img src="image/name1.png" alt="name.png" class="logo">

            <div class="container"> <!-- correct spelling -->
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

                        <table style="margin: -25px 0px 0px 60px;font-size: 24px;">
                            <tr>
                                <th style="background: transparent"><?php echo $row['telemedicine_count']; ?></th>
                            </tr>
                        </table>
                    <?php

                    } else {
                        echo "No data Found!";
                    }
                    mysqli_close($connect);
                    ?>
                    <div style="margin: -70px 0px 0px 70px;">Total Telemedicine Appointment</div>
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

                        <table style="margin: -25px 0px 0px 60px;font-size: 24px;">
                            <tr>
                                <th style="background: transparent"><?php echo $row['physical_count']; ?></th>
                            </tr>
                        </table>
                    <?php

                    } else {
                        echo "No data Found!";
                    }
                    mysqli_close($connect);
                    ?>
                    <div style="margin: -70px 0px 0px 70px;">Total Physical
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

                        <table style="margin: -25px 0px 0px 50px;font-size: 24px;">
                            <tr>
                                <th style="background: transparent"><?php echo $row['total']; ?></th>
                                <td style="background: transparent;border:none;font-size:12px;margin: 0px 0px 0px 0px"><?php echo $row['symptoms']; ?></td>
                            </tr>
                        </table>
                    <?php

                    } else {
                        echo "No data Found!";
                    }
                    mysqli_close($connect);
                    ?>
                    <div style="margin: -70px 0px 0px 70px;">Most Common <br> Diagnosis</div>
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

                        <table style="margin: -25px 0px 0px 60px;font-size: 24px;">
                            <tr>

                                <th style="background: transparent"><?php echo $row['approve_count']; ?></th>
                            </tr>
                        </table>
                    <?php

                    } else {
                        echo "No data Found!";
                    }
                    mysqli_close($connect);
                    ?>
                    <div style="margin: -70px 0px 0px 70px;">Approved Appointment</div>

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

                        <table style="margin: -25px 0px 0px 60px;font-size: 24px;">
                            <tr>
                                <th style="background: transparent"><?php echo $row['pen_count']; ?></th>
                            </tr>
                        </table>
                    <?php

                    } else {
                        echo "No data Found!";
                    }
                    mysqli_close($connect);
                    ?>
                    <div style="margin: -70px 0px 0px 70px;">Pending Appointment</div>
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
                                    <div style="margin: 0px 0px 0px 10px">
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
                                    <div style="margin: 0px 0px 0px 30px">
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
                                    <div style="margin: 5px 0px 0px -5px">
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
                                    <div style="margin: 0px 0px 0px 10px">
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
                                    <div style="margin: 0px 0px 0px -3px">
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
                                    <div style="margin: 0px 0px 0px 5px">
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
                                    <div style="margin: 0px 0px 0px -3px">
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
                                    <div style="margin: 0px 0px 0px -2px">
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
                    <a href="doctor_dashboard.php#patient"> <button class="button">VIEW ALL</button></a>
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

        <section id="profile" class="pro section-content">
            <nav class="navi">

                <div class="container">Doctor Profile</div>
            </nav>

            <?php
            include 'connection.php';

            $user = $_SESSION['doctor_username'];
            $sql = "SELECT doctor_details.ID, doctor_details.F_name, doctor_details.L_name, doctor_details.Email, doctor_details.Contact,
            doctor_details.Specialization, doctor_details.`License_no.`, doctor_registration.username
            FROM doctor_details
            INNER JOIN doctor_registration ON doctor_details.ID = doctor_registration.ID
            WHERE doctor_registration.username = '$user'";
            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Query Failed: " . mysqli_error($connect));
            }

            if (mysqli_num_rows($result) > 0) {
            ?>

                <div style=" background: var(--color); padding: 30px; width: 100%; height: 650px; overflow: scroll;">
                    <table style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color2);">
                            <th>#</th>
                            <th>First Name</th>
                            <th>Last Name </th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Specialization</th>
                            <th>License #</th>
                            <th colspan="2">ACTION</th>
                        </tr>

                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>

                            <tr class="container10">
                                <td><?php echo $row['ID']; ?></td>
                                <td><?php echo $row['F_name']; ?></td>
                                <td><?php echo $row['L_name']; ?></td>
                                <td><?php echo $row['Email']; ?></td>
                                <td><?php echo $row['Contact']; ?></td>
                                <td><?php echo $row['Specialization']; ?></td>
                                <td><?php echo $row['License_no.']; ?></td>

                                <td><a href="edit11.php?id=<?php echo $row['ID']; ?>">

                                        <button style="border: none; background-color: transparent; cursor: pointer; background: #FFC107; padding: 6px; border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = '#FFC107'; this.style.fontWeight = 'normal'; this.style.color = 'rgb(0 0 0)';">UPDATE</button>
                                    </a></td>
                            </tr>

                        <?php } ?>
                    </table>
                </div>

            <?php
            } else {
                echo "No data found!!";
            }
            mysqli_close($connect);
            ?>
            </div>


        </section>


        <!-- ================================================================================================================================================================== -->

        <section id="patient" class="pat section-content">
            <nav class="navi">
                <div class="container">Patient Records</div>
            </nav>
            <?php
            include 'connection.php';
            $search = isset($_GET['search']) ? mysqli_real_escape_string($connect, $_GET['search']) : '';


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
            <div class="container8">
                <form method="GET" action="#patient" style=" margin: 20px;
                display: flex;
                gap: 10px;
                top: 0;
                left: 0;
                right: 0;
                background: transparent;
                padding: 10px;
                z-index: 1000;">
                    <input type="text" name="search" placeholder="Search patient..." style="padding: 8px 15px;
    border: 1px solid var(--color2);
    border-radius: 4px;
    width: 300px;
    font-size: 14px;
    margin: 0px 0px 0px -20px;
    background: transparent;" value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" style=" padding: 8px 20px;
    background: var(--background-color);
    color: var(--color);
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: var(--tran-02);
    margin: 0px 0px 0px 10px;"
                        onmouseover="this.style.background='#123897d7'; this.style.fontWeight='bold';"
                        onmouseout="this.style.background='var(--background-color)'; this.style.fontWeight='normal';">Search</button>
                </form>
                <?php if (mysqli_num_rows($result) > 0) { ?>
                    <table border="1" class="container7">
                        <tr class="container9">
                            <th style="border: none; padding: 10px; text-align: left;">#</th>
                            <th style="border: none; padding: 10px; text-align: left;">Firstname</th>
                            <th style="border: none; padding: 10px; text-align: left;">Lastname</th>
                            <th style="border: none; padding: 10px; text-align: left;">Age</th>
                            <th style="border: none; padding: 10px; text-align: left;">Sex</th>
                            <th style="border: none; padding: 10px; text-align: left;">Date of Birth</th>
                            <th style="border: none; padding: 10px; text-align: left;">Address</th>
                            <th style="border: none; padding: 10px; text-align: left;">Contact Number</th>
                            <th style="border: none; padding: 10px; text-align: left;">Email</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr class="container10" style="border: none; border-top: 1px solid #7080905c; border-bottom: 1px solid #7080905c;">
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['ID']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['F_name']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['L_name']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['Age']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['Sex']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['Date_Birth']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['Address']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['Contact_Number']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['Email']; ?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </table>
            </div>
        <?php
                } else {
        ?>
            <div style="padding: 20px; text-align: center;">
                No patient data available.
            </div>
        <?php }
                mysqli_close($connect)
        ?>
        </div>
        <!-- Patient content -->
        </section>

        <section id="appointment" class="app section-content">
            <nav class="navi">
                <div class="container">Appointments</div>
            </nav>
            <?php
            include 'connection.php';
            $search = isset($_GET['search_appointment']) ? mysqli_real_escape_string($connect, $_GET['search_appointment']) : '';

            $sql = "SELECT `ID`, `date`, `time`, `type`, `status` FROM `appointments_details` 
        WHERE type= 'Telemedicine'";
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
                <div style=" background: var(--color);
                padding: 20px;
                width: 100%;
                height: 300px;
                overflow: scroll;
                margin: 0px 0px 20px 0px;">

                    <form method="GET" action="" style=" margin: 20px;
                display: flex;
                gap: 10px;
                top: 0;
                left: 0;
                right: 0;
                background: transparent;
                padding: 10px;
                z-index: 1000;">
                        <input type="text" name="search_appointment" placeholder="Search appointments..." style="padding: 8px 15px;
    border: 1px solid var(--color2);
    border-radius: 4px;
    width: 300px;
    font-size: 14px;
    margin: 0px 0px 0px 20px;
    background: transparent;" value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" style=" padding: 8px 20px;
    background: var(--background-color);
    color: var(--color);
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: var(--tran-02);
    margin: 0px 0px 0px 10px;"
                            onmouseover="this.style.background='#123897d7'; this.style.fontWeight='bold';"
                            onmouseout="this.style.background='var(--background-color)'; this.style.fontWeight='normal';">Search</button>

                    </form>
                    <table border="1" style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">

                        <tr style="background: var(--color1);color: var(--color)">
                            <th colspan="10">TELEMEDICINE</th>
                        </tr>

                        <tr style="background: var(--color2);">

                            <th style="border: none; padding: 10px; text-align: left;">#</th>
                            <th style="border: none; padding: 10px; text-align: left;">Data</th>
                            <th style="border: none; padding: 10px; text-align: left;">Time</th>
                            <th style="border: none; padding: 10px; text-align: left;">Type</th>
                            <th style="border: none; padding: 10px; text-align: left;">Status</th>
                            <th style="border: none; padding: 10px; text-align: left;" colspan="3">ACTION</th>

                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>

                            <tr style="border: none; border-top: 1px solid #7080905c; border-bottom: 1px solid #7080905c;">
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['ID']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['date']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo date('h:i A', strtotime($row['time'])); ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['type']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['status']; ?></td>

                                <td style="border: none; padding: 10px; text-align: left;"><a href="approve2.php?ID=<?php echo $row['ID'] ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background:rgb(83, 145, 72);
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = 'rgba(53, 95, 46, 0.4)145, 72)'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = 'rgb(83, 145, 72)';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">APPROVE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="resched1.php?id_sched=<?php echo $row['ID'] ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background:rgb(147, 159, 152);
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = 'rgba(147, 159, 152, 0.6)'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = 'rgb(147, 159, 152)';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">RESCHEDULE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="reject1.php?id_reject=<?php echo $row['ID'] ?>"><button style="border: none;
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

            <?php
            include 'connection.php';

            $sql = "SELECT `ID`, `date`, `time`, `type`, `status` FROM `appointments_details` 
            WHERE type= 'Physical Visit'";

            if (isset($_POST['physical_submit'])) {
                $search = mysqli_real_escape_string($connect, $_POST['physical_search']);
                $sql = "SELECT `ID`, `date`, `time`, `type`, `status` FROM `appointments_details` 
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
                    overflow: scroll;
                    margin: 0px 0px 20px 0px;">
                    <div style="background: var(--color); padding: 20px; width: 100%; height: 300px; overflow: scroll; margin: 0px 0px 20px 0px;">
                        <form method="POST" action="" name="physical_search_form">
                            <div style="display: flex; gap: 10px; margin-bottom: 20px; margin-left: 45px;">
                                <input type="text" name="physical_search" placeholder="Search Physical Visit..." style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 300px;">
                                <button type="submit" name="physical_submit" style="padding: 8px 15px; background:  #0F214D; color: var(--color); border: none; border-radius: 4px; cursor: pointer;"
                                    onmouseover="this.style.background='#123897d7'; this.style.fontWeight='bold';"
                                    onmouseout="this.style.background='var(--background-color)'; this.style.fontWeight='normal';">Search</button>
                            </div>
                        </form>

                        <table border="1" style="border: none; border-collapse: collapse; width: 94%; margin: 0px 0px 0px 45px;">
                            <tr style="background: var(--color1); color: var(--color)">
                                <th colspan="10">PHYSICAL VISIT</th>
                            </tr>
                            <tr style="background: var(--color2);">
                                <th style="border: none; padding: 10px; text-align: left;">#</th>
                                <th style="border: none; padding: 10px; text-align: left;">Data</th>
                                <th style="border: none; padding: 10px; text-align: left;">Time</th>
                                <th style="border: none; padding: 10px; text-align: left;">Type</th>
                                <th style="border: none; padding: 10px; text-align: left;">Status</th>
                                <th style="border: none; padding: 10px; text-align: left;" colspan="3">ACTION</th>
                            </tr>
                            <?php
                            while ($row = mysqli_fetch_assoc($result)) {
                            ?>

                                <tr class="container18" style="border: none; border-top: 1px solid #7080905c; border-bottom: 1px solid #7080905c;">
                                    <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['ID']; ?></td>
                                    <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['date']; ?></td>
                                    <td style="border: none; padding: 10px; text-align: left;"><?php echo date('h:i A', strtotime($row['time'])); ?></td>
                                    <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['type']; ?></td>
                                    <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['status']; ?></td>

                                    <td style="border: none; padding: 10px; text-align: left;"><a href="approve1.php?ID=<?php echo $row['ID'] ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: rgb(83, 145, 72);
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                                onmouseover="this.style.background = 'rgba(53, 95, 46, 0.4)145, 72)'; this.style.fontWeight = 'bold';"
                                                onmouseout="this.style.background = 'rgb(83, 145, 72)';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">APPROVE</button></a></td>
                                    <td style="border: none; padding: 10px; text-align: left;"><a href="resched1.php?id_sched=<?php echo $row['ID'] ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background:rgb(147, 159, 152);
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                                onmouseover="this.style.background = 'rgba(147, 159, 152, 0.6)'; this.style.fontWeight = 'bold';"
                                                onmouseout="this.style.background = 'rgb(147, 159, 152)';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">RESCHEDULE</button></a></td>
                                    <td style="border: none; padding: 10px; text-align: left;"><a href="reject1.php?id_reject=<?php echo $row['ID'] ?>"><button style="border: none;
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

            // Initialize search query
            $search = '';
            if (isset($_GET['search'])) {
                $search = mysqli_real_escape_string($connect, $_GET['search']);
                $sql = "SELECT * FROM `complaints` 
                WHERE 
                ID LIKE '%$search%' 
                OR symptoms LIKE '%$search%' 
                OR duration LIKE '%$search%' 
                OR severity LIKE '%$search%'
                OR cause LIKE '%$search%'";
            } else {
                $sql = "SELECT * FROM `complaints`";
            }

            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Connection Failed: " . mysqli_connect_error());
            }
            ?>

            <div style="background: var(--color); padding: 30px; width: 100%; height: 90%; overflow-y: auto;">
                <!-- Search Form -->
                <form method="GET" action="#complaints" style="margin: 0 0 20px 45px; display: flex; width: 94%;">
                    <input type="text" name="search" placeholder="Search complaints..."
                        value="<?php echo htmlspecialchars($search); ?>"
                        style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; margin-right: 10px;width: 300px">
                    <button type="submit"
                        style="padding: 8px 15px; background:var(--background-color); color: white; border: none; border-radius: 4px; cursor: pointer;"
                        onmouseover="this.style.background='#123897d7'; this.style.fontWeight='bold';"
                        onmouseout="this.style.background='var(--background-color)'; this.style.fontWeight='normal';">
                        Search
                    </button>
                </form>

                <?php if (mysqli_num_rows($result) > 0): ?>
                    <table border="1" style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color2);">
                            <th style="border: none; padding: 10px; text-align: left;">#</th>
                            <th style="border: none; padding: 10px; text-align: left;">Primary Cause</th>
                            <th style="border: none; padding: 10px; text-align: left;">Symptoms</th>
                            <th style="border: none; padding: 10px; text-align: left;">Duration</th>
                            <th style="border: none; padding: 10px; text-align: left;">Severity</th>
                            <th style="border: none; padding: 10px; text-align: left;" colspan="2">ACTION</th>
                        </tr>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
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
                        <?php endwhile; ?>
                    </table>
                <?php else: ?>
                    <div style="margin: 20px 0px 60px 45px; width: 94%;">
                        No records found<?php echo !empty($search) ? ' matching your search' : ''; ?>!
                    </div>
                <?php endif; ?>
            </div>
            <?php mysqli_close($connect); ?>
        </section>
        <!-- Complaints content -->

        <section id="prescription" class="pres section-content">
            <nav class="navi">
                <div class="container">Prescriptions</div>
            </nav>
            <?php
            include 'connection.php';
            $search_prescription = isset($_GET['search_prescription']) ? mysqli_real_escape_string($connect, $_GET['search_prescription']) : '';

            $sql = "SELECT * FROM `prescriptions`";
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
                    <form method="GET" action="#prescription" style="margin-bottom: 20px; margin-left: 45px;">
                        <div style="display: flex; gap: 10px;">
                            <input type="text" name="search_prescription" placeholder="Search prescription..." style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 300px;" value="<?php echo isset($_GET['search_prescription']) ? htmlspecialchars($_GET['search_prescription']) : ''; ?>">
                            <button type="submit" style="padding: 8px 15px; background: #0F214D; color: var(--color); border: none; border-radius: 4px; cursor: pointer;" onmouseover="this.style.background='#123897d7'; this.style.fontWeight='bold';"
                                onmouseout="this.style.background='var(--background-color)'; this.style.fontWeight='normal';">Search</button>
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
                            <th style="border: none; padding: 10px; text-align: left;" colspan="2">Action</th>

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
                                <td style="border: none; padding: 10px; text-align: left;"><a href="edit10.php?id=<?php echo $row['id']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';;"
                                            onmouseout="this.style.background = ' #FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td style="border: none; padding: 10px; text-align: left;"><a href="delete10.php?id_delete=<?php echo $row['id']; ?>"><button style="border: none;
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
                </select>

                <div id="month-container" style="display: none;">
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
                    height: 650px;
                    overflow: scroll;
                    ">
                    <table border="1" style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color2);">
                            <th style="border: none; padding: 10px; text-align: left;">Name</th>
                            <th style="border: none; padding: 10px; text-align: left;">Age</th>
                            <th style="border: none; padding: 10px; text-align: left;">rate</th>
                            <th style="border: none; padding: 10px; text-align: left;">Feedback</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr style="border: none; border-top: 1px solid #7080905c; border-bottom: 1px solid #7080905c;">
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['name']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['age']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['rate']; ?></td>
                                <td style="border: none; padding: 10px; text-align: left;"><?php echo $row['feedback']; ?></td>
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
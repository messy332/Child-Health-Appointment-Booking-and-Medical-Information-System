<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ei=edge">
    <link rel="stylesheet" href="../clinic_system/css/nav.css">
    <link rel="icon" type="image/png" href="image/logo.png">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>admin/dashboard</title>
</head>

<body>
    <nav class="sidenav close">
        <header>
            <div class="image-text">
                <span class="image">
                </span>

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

            <img src="image/name.png" alt="name.png" class="logo">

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

                        <table style="margin: -25px 0px 0px 60px;font-size: 24px;">
                            <tr>
                                <th style="background: transparent"><?php echo $row['total']; ?></th>
                                <td style="background: transparent"><?php echo $row['symptoms']; ?></td>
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

            $sql = "SELECT * FROM `patient_information`";
            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Connection Failed: " . mysqli_connect_error());
            }
            if (mysqli_num_rows($result) > 0) {
            ?>
                <div class="container8">
                    <table border="1" class="container7">
                        <tr class="container9">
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
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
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
                                <td><a href="edit.php?id=<?php echo $row['ID']; ?>"><button class="edit">UPDATE</button></a></td>
                                <td><a href="delete.php?id_delete=<?php echo $row['ID']; ?>"><button class="delete">DELETE</button></a></td>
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
            <!-- Patient content -->
        </section>

        <section id="appointment" class="app section-content">
            <nav class="navi">
                <div class="container">Appointments</div>
            </nav>
            <?php
            include 'connection.php';

            $sql = "SELECT `ID`, `date`, `time`, `type`, `status` FROM `appointments_details` 
        WHERE type= 'Telemedicine'";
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
                    <table border="1" style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">

                        <tr style="background: var(--color1);color: var(--color)">
                            <th colspan="10">TELEMEDICINE</th>
                        </tr>

                        <tr style="background: var(--color2);">

                            <th>#</th>
                            <th>Data</th>
                            <th>Time</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th colspan="5">ACTION</th>

                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>

                            <tr>
                                <td><?php echo $row['ID']; ?></td>
                                <td><?php echo $row['date']; ?></td>
                                <td><?php echo $row['time']; ?></td>
                                <td><?php echo $row['type']; ?></td>
                                <td><?php echo $row['status']; ?></td>
                                <td><a href="edit1.php?id=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = '#FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td><a href="delete1.php?id_delete=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background:#007BFF;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#007bffa7'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = '#007BFF';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">DELETE</button></a></td>
                                <td><a href="doc_approve.php?ID=<?php echo $row['ID'] ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background:rgb(83, 145, 72);
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = 'rgba(53, 95, 46, 0.4)145, 72)'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = 'rgb(83, 145, 72)';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">APPROVE</button></a></td>
                                <td><a href="resched.php?id_sched=<?php echo $row['ID'] ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background:rgb(147, 159, 152);
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = 'rgba(147, 159, 152, 0.6)'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = 'rgb(147, 159, 152)';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">RESCHEDULE</button></a></td>
                                <td><a href="reject.php?id_reject=<?php echo $row['ID'] ?>"><button style="border: none;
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
                    <table border="1" style="border: none; border-collapse: collapse; width: 94%; margin: 0px 0px 0px 45px;">
                        <tr style="background: var(--color1); color: var(--color)">
                            <th colspan="10">PHYSICAL VISIT</th>
                        </tr>
                        <tr style="background: var(--color2);">
                            <th>#</th>
                            <th>Data</th>
                            <th>Time</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th colspan="5">ACTION</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>

                            <tr class="container18">
                                <td><?php echo $row['ID']; ?></td>
                                <td><?php echo $row['date']; ?></td>
                                <td><?php echo $row['time']; ?></td>
                                <td><?php echo $row['type']; ?></td>
                                <td><?php echo $row['status']; ?></td>
                                <td><a href="edit1.php?id=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background:#FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = '#FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td><a href="delete1.php?id_delete=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #007BFF ;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#007bffa7'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = '#007BFF ';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">DELETE</button></a></td>
                                <td><a href="approve.php?ID=<?php echo $row['ID'] ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: rgb(83, 145, 72);
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = 'rgba(53, 95, 46, 0.4)145, 72)'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = 'rgb(83, 145, 72)';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">APPROVE</button></a></td>
                                <td><a href="resched.php?id_sched=<?php echo $row['ID'] ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background:rgb(147, 159, 152);
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = 'rgba(147, 159, 152, 0.6)'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = 'rgb(147, 159, 152)';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">RESCHEDULE</button></a></td>
                                <td><a href="reject.php?id_reject=<?php echo $row['ID'] ?>"><button style="border: none;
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
                    <table border="1" style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color2);">
                            <th>#</th>
                            <th>Symptoms</th>
                            <th>Duration</th>
                            <th>Severity</th>
                            <th colspan="2">ACTION</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td><?php echo $row['ID']; ?></td>
                                <td><?php echo $row['symptoms']; ?></td>
                                <td><?php echo $row['duration']; ?></td>
                                <td><?php echo $row['severity']; ?></td>
                                <td><a href="edit2.php?id=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';"
                                            onmouseout="this.style.background = '#FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td><a href="delete2.php?id_delete=<?php echo $row['ID']; ?>"><button style="border: none;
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

            $sql = "SELECT * FROM `prescriptions`";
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
                    <table border="1" style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color2);">
                            <th>#</th>
                            <th>Medicine</th>
                            <th>Dosage</th>
                            <th>Frequency</th>
                            <th>Duration</th>
                            <th>Instruction</th>
                            <th colspan="2">ACTION</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['medicine_name']; ?></td>
                                <td><?php echo $row['dosage']; ?></td>
                                <td><?php echo $row['frequency']; ?></td>
                                <td><?php echo $row['duration']; ?></td>
                                <td><?php echo $row['instructions']; ?></td>

                                <td><a href="edit3.php?id=<?php echo $row['id']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';;"
                                            onmouseout="this.style.background = ' #FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td><a href="delete3.php?id_delete=<?php echo $row['id']; ?>"><button style="border: none;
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
                            <th>#</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Email</th>
                            <th colspan="2">ACTION</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr class="container10">
                                <td><?php echo $row['ID']; ?></td>
                                <td><?php echo $row['username']; ?></td>
                                <td><?php echo $row['password']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><a href="edit9.php?id=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';;"
                                            onmouseout="this.style.background = ' #FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td><a href="delete9.php?id_delete=<?php echo $row['ID']; ?>"><button style="border: none;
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
                    <table style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color2);">
                            <th>#</th>
                            <th>First Name</th>
                            <th>Last Name </th>
                            <th>Age</th>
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
                                <td><?php echo $row['Age']; ?></td>
                                <td><?php echo $row['Email']; ?></td>
                                <td><?php echo $row['Contact']; ?></td>
                                <td><?php echo $row['Specialization']; ?></td>
                                <td><?php echo $row['License_no.']; ?></td>
                                <td><a href="edit7.php?id=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';;"
                                            onmouseout="this.style.background = ' #FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td><a href="delete7.php?id_delete=<?php echo $row['ID']; ?>"><button style="border: none;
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
                            <th>#</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th colspan="2">ACTION</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr class="container10">
                                <td><?php echo $row['ID']; ?></td>
                                <td><?php echo $row['username']; ?></td>
                                <td><?php echo $row['password']; ?></td>
                                <td><a href="edit8.php?id=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';;"
                                            onmouseout="this.style.background = ' #FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>

                                <td><a href="delete8.php?id_delete=<?php echo $row['ID']; ?>"><button style="border: none;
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
                    height: 650px;
                    overflow: scroll;
                    ">
                    <table border="1" style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color2);">
                            <th>Name</th>
                            <th>Age</th>
                            <th>rate</th>
                            <th>Feedback</th>
                            <th colspan="2">Action</th>
                        </tr>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['age']; ?></td>
                                <td><?php echo $row['rate']; ?></td>
                                <td><?php echo $row['feedback']; ?></td>
                                <td><a href="edit4.php?id=<?php echo $row['ID']; ?>"><button style="border: none;
                                background-color: transparent; 
                                cursor: pointer;
                                background: #FFC107;
                                padding: 6px;
                                cursor: pointer;
                                border-radius: 2px;"
                                            onmouseover="this.style.background = '#ffc10782'; this.style.fontWeight = 'bold';;"
                                            onmouseout="this.style.background = ' #FFC107';this.style.fontWeight = 'normal';this.style.color = 'rgb(0 0 0)';">UPDATE</button></a></td>
                                <td><a href="delete4.php?id_delete=<?php echo $row['ID']; ?>"><button style="border: none;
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
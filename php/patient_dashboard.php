<?php
session_start();

// Check if user is logged in as patient
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
header("Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0");

include 'db_patient_info.php';


$username = mysqli_real_escape_string($connect, $_SESSION['username']);

$sql = "SELECT patient_information.ID,patient_information.F_name, patient_information.L_name, patient_information.Age, patient_information.Sex, patient_information.Date_Birth, patient_information.Address, patient_information.Contact_Number, patient_information.Email, registration.username
FROM patient_information
INNER JOIN registration ON patient_information.ID = registration.ID
WHERE registration.username ='$username'";

$result = mysqli_query($connect, $sql);

if (!$result) {
    die("Connection Failed: " . mysqli_connect_error());
}

$user = mysqli_fetch_assoc($result);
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
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../css/pat_dash.css?<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="../image/png" href="image/logo.png">

    <title>patient/dashboard</title>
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
                    if (!data.logged_in || data.role !== 'patient') {
                        window.location.href = 'login.php';
                    }
                });
        }
        setInterval(checkLogin, 1000);

        // Prevent access to other role pages
        function preventOtherRoleAccess() {
            if (window.location.href.includes('admin.php') ||
                window.location.href.includes('doctor_dashboard.php')) {
                window.location.href = 'patient_dashboard.php';
            }
        }

        // Clear browser history on page load
        window.onload = function() {
            if (window.performance && window.performance.navigation.type === window.performance.navigation.TYPE_BACK_FORWARD) {
                window.location.href = 'patient_dashboard.php';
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
            </div>

            <div class="border1">
                <div class="border">
                    <p class="name">
                        <i class='bx bxs-user icon' style="color: var(--body-color)"></i> <?php echo $_SESSION['username']; ?>
                        <i class='bx bxs-circle icon1'></i>
                    </p>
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
                                <span class="text nav-text">Home
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#per/app" class="link">
                            <i class='bx bxs-user-detail icons'></i>

                            <span class="text nav-text">Personal Details</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#per/app" class="link">
                            <i class='bx bx-calendar-alt icons'></i>

                            <span class="text nav-text">Appointment</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#comp/pres" class="link">
                            <i class='bx bx-user-voice icons'></i>

                            <span class="text nav-text">Complaint</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#comp/pres" class="link">
                            <i class='bx bx-edit icons'></i>

                            <span class="text nav-text">Prescription</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#terms/con" class="link">
                            <i class='bx bx-book-open icons'></i>
                            <span class="text nav-text">Terms & Condition</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#terms/con" class="link">
                            <i class='bx bxs-lock-alt icons'></i>
                            <span class="text nav-text">Privacy & Policy</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#fed/con" class="link">
                            <i class='bx bx-chat icons'></i>
                            <span class="text nav-text">Feedback</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="menu">
                <ul class="menu-links">
                    <li class="nav-link">
                        <a href="#fed/con" class="link">
                            <i class='bx bxs-contact icons'></i>
                            <span class="text nav-text">Contact Us</span>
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
    </nav>

    <main class="main-content">
        <section id="dashboard" class="dash section-content">
            <nav class="navi1">
                <i class="fa-solid fa-stethoscope"></i>
                <div class="container1">
                    Home
                </div>

                <div class="container2">
                    <div class="container3">

                        <div>
                            <p class="sentence"><strong>Child Health Medical System</strong>
                                provides parents with a convenient platform for scheduling pediatric appointments, ensuring high-quality care for routine checkups, immunizations, and emergencies, ensuring parents can easily connect with pediatricians through telehealth.</p>
                        </div>
                        <div>

                            <h1>Mission</h1>
                            <p class="sentence1">It is by providing easy, safe, and parent-friendly systems for online booking
                                that we ensure all the kids would be getting medical attention in time, thus enabling easy
                                retrieval of pediatric expertise for parents.</p>
                        </div>

                        <div>
                            <h1>Vision
                            </h1>
                            <p class="sentence2">That would make the practice of pediatrics easy, accessible,
                                and stress-free for parents through the interface of technology and healthcare.
                                Child Health Medical System guarantees every parent that health is no longer
                                their responsibility alone, but their child's.</p>
                        </div>
                    </div>
                </div>
            </nav>
            <img src="../image/sidev.png" alt="sidev.png" class="image7">

            <div class="container4">
                <div class="container8">
                    <div class="container5">
                        <div class="div">
                            <p class="paragraph"><i class='bx bx-calendar'></i>View-Schedule
                                <a href="patient_dashboard.php#per/app">
                                    <button class="button"
                                        onmouseover="this.style.background='var(--backup)';"
                                        onmouseout="this.style.background='var(--header)';">
                                        VIEW
                                    </button>
                                </a>
                            </p>
                            <div class="div1">
                                <p class="paragraph1">Personal_Information Appointment Complaint Prescription</p>
                            </div>
                            <div class="div3">
                                <p class="para3">Show_Details</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            </div>
            </nav>


        </section>

        <section id="per/app" class="sec section-content">
            <nav class="navi1">
            </nav>

            <div class="table5">
                <div class="table3">
                    <div class="container con">Personal Information</div>
                    <table class="table4">
                        <tr class="row1">
                            <th></th>
                            <th>Patient ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Age</th>
                            <th>Sex</th>
                            <th>Date of Birth</th>
                            <th>Address</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th colspan="2">Action</th>
                        </tr>
                    </table>
                </div>

                <table class="table1">
                    <tr style="height: 40px; background-color: #27374D; color: rgb(255 255 255);">
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td><?php echo $user['ID']; ?></td>
                        <td><?php echo $user['F_name']; ?></td>
                        <td><?php echo $user['L_name']; ?></td>
                        <td><?php echo $user['Age']; ?></td>
                        <td><?php echo $user['Sex']; ?></td>
                        <td><?php echo $user['Date_Birth']; ?></td>
                        <td><?php echo $user['Address']; ?></td>
                        <td><?php echo $user['Contact_Number']; ?></td>
                        <td><?php echo $user['Email']; ?></td>
                        <td><a href="edit5.php?id=<?php echo $user['ID']; ?>"><button class="can100">EDIT</button></a></td>

                    </tr>
                </table>
            </div>
            </div>


            <!-- =================================================================================================================================== -->

            <?php
            $username = $_SESSION['username'];

            $sql = "SELECT appointments_details.ID, appointments_details.date, appointments_details.time,appointments_details.type, appointments_details.status,registration.username
    FROM appointments_details
    LEFT JOIN registration ON appointments_details.ID = registration.ID
    WHERE registration.username = '$username'";

            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Connection Failed: " . mysqli_connect_error());
            }
            $username = mysqli_fetch_assoc($result);
            ?>

            <div class="table_5">
                <div class="">
                    <div class="container app">Appointment</div>

                    <div class="table_3">
                        <table class="table_4">
                            <tr class="row_1">
                                <th>Patient Id</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th colspan="2">Action</th>
                            </tr>
                    </div>

                    <table class="table_1">
                        <tr style="height: 50px; background-color: #27374D; color: rgb(255 255 255);">
                        </tr>

                        <tr>
                            <td></td>
                            <td></td>
                            <td><?php echo $username['ID'] ?></td>
                            <td><?php echo $username['date'] ?></td>
                            <td><?php
                                $time_24 = $username['time'];
                                $time_obj = new DateTime($time_24);
                                echo $time_obj->format('h:i A'); // Formats to 12-hour with AM/PM
                                ?></td>
                            <td><?php echo $username['type'] ?></td>
                            <td><?php echo $username['status'] ?></td>
                            <td><a href="cancelled.php?ID=<?php echo $username['ID'] ?>"><button class="can100">CANCEL</button></a></td>

                        </tr>
                    </table>
                </div>
            </div>

        </section>







        <!-- =================================================================================================================================== -->


        <section id="comp/pres" class="comp section-content">
            <nav class="navi1">
                <div class="container"></div>
            </nav>

            <?php
            $username = $_SESSION['username'];

            $sql = "SELECT appointments_details.ID,complaints.ID,registration.username,complaints.cause, complaints.symptoms, complaints.duration, complaints.severity
    FROM ((appointments_details
    LEFT JOIN registration ON appointments_details.ID = registration.ID)
    LEFT JOIN complaints ON appointments_details.ID = complaints.ID)
    WHERE registration.username = '$username'";

            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Connection Failed: " . mysqli_connect_error());
            }
            $row = mysqli_fetch_assoc($result);
            ?>

            <div class="table_7">
                <div class="">
                    <div class="container com">Complaint</div>

                    <div class="">
                        <table class="table_10">
                            <tr class="row_2">
                                <th>Patient Id</th>
                                <th>Primary Cause</th>
                                <th>Symptoms</th>
                                <th>Duration</th>
                                <th>Severity</th>
                                <th colspan="2">Action</th>
                            </tr>
                        </table>
                    </div>

                    <table class="table_9">
                        <tr style="height: 50px; background-color: #27374D; color: rgb(255 255 255);">
                        </tr>

                        <tr>
                            <td></td>
                            <td></td>
                            <td><?php echo $row['ID'] ?></td>
                            <td><?php echo $row['cause'] ?></td>
                            <td><?php echo $row['symptoms'] ?></td>
                            <td><?php echo $row['duration'] ?></td>
                            <td><?php echo $row['severity'] ?></td>
                            <td><a href="edit6.php?id=<?php echo $row['ID']; ?>"><button class="can100">EDIT</button></a></td>

                        </tr>
                    </table>
                </div>
            </div>




            <!-- =================================================================================================================================== -->

            <?php
            $username = $_SESSION['username'];

            $sql = "SELECT appointments_details.ID,registration.username, prescriptions.id,
            prescriptions.medicine_name,prescriptions.dosage,prescriptions.frequency,prescriptions.duration,prescriptions.instructions
    FROM ((appointments_details
    LEFT JOIN registration ON appointments_details.ID = registration.ID)
    LEFT JOIN prescriptions ON appointments_details.ID = prescriptions.ID)
    WHERE registration.username = '$username'";

            $result = mysqli_query($connect, $sql);

            if (!$result) {
                die("Connection Failed: " . mysqli_connect_error());
            }
            $username = mysqli_fetch_assoc($result);
            ?>

            <div class="table_70">
                <div class="">
                    <div class="container compt">Prescription</div>

                    <div class="">
                        <table class="table_100">
                            <tr class="row_20">
                                <img src="../image/rx.png" alt="rx.png" class="rx">
                                <th>Patient Id</th>
                                <th>Medicine</th>
                                <th>Dosage</th>
                                <th>Frequency</th>
                                <th>Duration</th>
                                <th>Instruction</th>
                            </tr>
                        </table>
                    </div>

                    <table class="table_90">
                        <tr style="height: 50px; background-color: #27374D; color: rgb(255 255 255);">
                        </tr>

                        <tr>
                            <td></td>
                            <td></td>
                            <td><?php echo $username['id'] ?></td>
                            <td><?php echo $username['medicine_name'] ?></td>
                            <td><?php echo $username['dosage'] ?></td>
                            <td><?php echo $username['frequency'] ?></td>
                            <td><?php echo $username['duration'] ?></td>
                            <td><?php echo $username['instructions'] ?></td>
                        </tr>
                    </table>
                </div>
                <p class="name3">Prixtone Tui, M.D</p>
                <p class="name4">License No. 123456789</p>
                <p class="name5">PHYSICIAN</p>
            </div>

        </section>

        <section id="terms/con" class="trems section-content">
            <nav class="navi1">
                <div class="container"></div>
            </nav>
            <img src="../image/condition.png" alt="condition.png" class="condition">
            <div>
                <img src="../image/chabs_phone.jpg" alt="chabs_phone.png" class="image5">
            </div>
            <div>
                <img src="../image/chabs_phone.jpg" alt="chabs_phone.png" class="image6">
            </div>
            <div class="terma">
                <div class="terms2" style="text-align: justify;padding: 5px;">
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

            <div class="terma1">
                <div class="terms3" style="text-align: justify;padding: 5px;">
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

        <section id="fed/con" class="feed section-content">
            <nav class="navi1">
                <div class="container"></div>
            </nav>

            <form action="reviews.php" method="POST" class="form">

                <img src="../image/logo.png" alt="logo.png" class="images1">
                <h2 class="logon">CHABS</h2>
                <br><br>
                <label for="">Name </label>
                <input type="text" name="name" placeholder="e.g Parminder Cristoria" required class="name1">
                <br><br>

                <label>Age </label>
                <select name="age" id="" required class="age">
                    <option value=""></option>
                    <option value="1 month">1 month</option>
                    <option value="2 months">2 months</option>
                    <option value="3 months">3 months</option>
                    <option value="4 months">4 months</option>
                    <option value="5 months">5 months</option>
                    <option value="6 months">6 months</option>
                    <option value="7 months">7 months</option>
                    <option value="8 months">8 months</option>
                    <option value="9 months">9 months</option>
                    <option value="10 months">10 months</option>
                    <option value="11 months">11 months</option>
                    <option value="1 year old">1 year old</option>
                    <option value="2 years old">2 years old</option>
                    <option value="3 years old">3 years old</option>
                    <option value="4 years old">4 years old</option>
                    <option value="5 years old">5 years old</option>
                    <option value="6 years old">6 years old</option>
                    <option value="7 years old">7 years old</option>
                    <option value="8 years old">8 years old</option>
                    <option value="9 years old">9 years old</option>
                    <option value="10 years old">10 years old</option>
                    <option value="11 years old">11 years old</option>
                    <option value="12 years old">12 years old</option>
                    <option value="13 years old">13 years old</option>
                    <option value="14 years old">14 years old</option>
                    <option value="15 years old">15 years old</option>
                    <option value="16 years old">16 years old</option>
                    <option value="17 years old">17 years old</option>
                    <option value="18 years old">18 years old</option>
                </select>
                <br><br>

                <label for="">Rate </label>
                <select name="rate" id="" class="rate" required>
                    <option value=""></option>
                    <option value="⭐☆☆☆☆">⭐☆☆☆☆</option>
                    <option value="⭐⭐☆☆☆">⭐⭐☆☆☆</option>
                    <option value="⭐⭐⭐☆☆">⭐⭐⭐☆☆</option>
                    <option value="⭐⭐⭐⭐☆">⭐⭐⭐⭐☆</option>
                    <option value="⭐⭐⭐⭐⭐">⭐⭐⭐⭐⭐</option>
                </select>
                <br><br>

                <textarea rows="5" name="feedback" style="margin: 0px 0px 0px 75px;" required class="fed" placeholder="write you experience on CHABS"></textarea>
                <br><br>

                <input type="submit" value="SUBMIT FEEDBACK" name="reviews" class="sub">
                <br><br>
            </form>

            <div class="footer1">
                <div class="footer9">
                    <div class="footer10">
                        <i class='bx bxl-gmail'></i>:chabs@gmail.com
                        <i class='bx bxs-phone'></i>:(+63)-938-290-7739<br><br>
                    </div>

                    <div class="footer11">
                        <i class='bx bx-current-location'></i>:A.Atega,Street,CabadbaranCity,Agusan,DelNorte
                        <i class='bx bxs-calendar'></i>:Mon-Fri|8am-5pm
                    </div>
                </div>
                <div class="">
                    <div class="footer4">
                        <a href="https://www.facebook/"><i class='bx bxl-facebook cone'></i></a>
                        <a href="https://www.instagram.com/"><i class='bx bxl-instagram cone'></i></a>
                        <a href="https://mail.google.com/"><i class='bx bxl-gmail cone'></i></a>
                        <a href="https://x.com/"><i class='bx bxl-twitter cone'></i></a>
                        <a href="https://web.telegram.org/"><i class='bx bxl-telegram cone'></i></a>
                    </div>
                    <footer class="footer3">
                        &copy; Child health Appointment Booking & Medical Information System, All Rights Reserved.
                    </footer>
                </div>
            </div>
        </section>
    </main>
    <script src="js/nav.js"></script>

</body>

</html>
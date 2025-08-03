<?php
session_start();

include 'db_patient_info.php';

// // Check if user is logged in and is a patient
// if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'patient') {
//     header('Location: login.php');
//     exit();
// }

if (!isset($_SESSION['username'])) {
    header('location: login.php');
    exit();
}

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
    <meta http-equiv="X-UA-Compatible" content="IE-Edge">
    <title>https://user.dashboard</title>
    <link rel="icon" type="image/png" href="image/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* logo Animation */
        body {
            width: 100%;
            height: 100vh;
        }

        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: gainsboro;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            transition: opacity 0.5s ease;
        }

        .preloader img {
            width: 150px;
            height: auto;
            margin-bottom: 10px;
            animation: rotateLogo 5s linear infinite;
        }

        @keyframes rotateLogo {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Navigation bar */
        .menu {
            width: 30px;
            height: 20px;
            background: none;
            border: none;
            margin: 0px 0px 0px 10px;
        }

        nav {
            background-color: #526D82;

            width: 100%;
            height: 50px;
            display: flex;
            z-index: 1000;
            top: 0;
            left: 0;
            position: fixed;
            cursor: pointer;
        }

        .display {
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
        }

        #offmenu {
            display: none;
        }

        ul {
            background-color: rgb(255, 255, 255);
            left: 0;
            margin: 40px 1000px 0px 0px;
            height: 100vh;
            position: fixed;
            padding: 20px 50px 10px 50px;
        }

        ul li {
            list-style: none;
        }

        ul li a {
            text-decoration: none;
        }

        /* user */
        .image {
            width: 50px;
            height: 50px;
            margin: 5px 0px 0px 0px;
        }

        /* Icon */
        .icon {
            color: #27374D;
        }

        /* Section */
        .section {
            width: 100%;
            min-height: 100vh;
            display: flex;
            z-index: 1;
            padding-top: 70px;
            background-color: #DDE6ED;
            border-bottom: 2px solid rgb(0, 0, 0);
        }

        .table {
            margin: 200px 0px 0px 220px;
            border: none;
            width: 100%;
        }

        .table1 {
            margin: 200px 0px 0px 450px;
            border: none;
            padding: 20px 20px 20px 20px;
        }

        .dash {
            position: absolute;
            margin: 13px 0px 0px 1350px;
            text-decoration: none;
            border-bottom: 1px solid rgb(67, 27, 15);
            color: rgb(255 255 255);
            font-weight: bold;
        }

        .bell {
            margin: 13px 0px 0px 1460px;
            position: absolute;
        }

        .image2 {
            position: fixed;
            bottom: 1px;
            right: 10px;
            width: 300px;
            height: auto;
            width: 200px;
        }

        .image4 {
            margin: 560px 0px 0px 630px;
            display: flex;
            gap: 30px;
            align-items: center;
            position: absolute;
        }

        .image3 {
            width: 30px;
            height: 30px;
        }

        .footer {
            position: absolute;
            width: 100%;
            border-top: 2px solid rgb(0 0 0);
            margin: 690px 0px 0px -470px;
        }

        .image5 {
            display: flex;
            gap: 30px;
            align-items: center;
            position: absolute;
            width: 20px;
            height: 20px;
        }

        .image6 {
            margin: 500px 0px 0px 150px;
        }

        .map-container {
            position: absolute;
            margin: 0px 0px 0px 630px;
        }

        .icon1 {
            position: absolute;
            margin: 50px 0px 0px 700px;
        }

        .icon2 {
            position: absolute;
            margin: 50px 0px 0px 700px;
        }

        .icon3 {
            position: absolute;
            margin: 50px 0px 0px 700px;
        }

        .icon4 {
            position: absolute;
            margin: 50px 0px 0px 700px;
        }

        .icon5 {
            position: absolute;
            margin: 50px 0px 0px 700px;
        }

        .icon6 {
            position: absolute;
            margin: 50px 0px 0px 700px;
        }

        .icon7 {
            position: absolute;
            margin: 50px 0px 0px 700px;
        }

        .icon8 {
            position: absolute;
            margin: 50px 0px 0px 700px;
        }

        .icon9 {
            position: absolute;
            margin: 50px 0px 0px 700px;
        }

        .icon10 {
            position: absolute;
            margin: 50px 0px 0px 700px;
        }
    </style>
</head>

<body>

    <div class="preloader" id="preloader">
        <img src="image/logo.png" alt="CHABS Logo">
    </div>
    <script>
        window.onload = function() {
            setTimeout(function() {
                document.getElementById("preloader").style.opacity = "0";
                setTimeout(function() {
                    document.getElementById("preloader").style.display = "none";
                }, 500);
            }, 2000);
        };
    </script>

    <nav>
        <a href="#dash" class="dash"><i class="fa-solid fa-stethoscope"></i> DashBoard</a>
        <i class="fa-solid fa-bell bell icon"></i>

        <button onclick="show()" class="display">
            <img src="image/menu.png" alt="menu.png" class="menu">
        </button>
    </nav>

    <div id="offmenu">
        <ul>
            <div>
                <img src="image/user.png" alt="user.png" class="image">
                <?php echo $_SESSION['username']; ?>
            </div>


            <br>
            <li><a href="#Details"><i class="fa-solid fa-circle-info icon"></i> Personal Details</a></li><br>
            <li><a href="#Appointment"><i class="fa-solid fa-calendar-check icon"></i> Appointment</a></li><br>
            <li><a href="#Status"><i class="fa-solid fa-bell icon"></i> Status</a></li><br>
            <li><a href="#Prescription"><i class="fa-solid fa-comment icon"></i>Prescription</a></li><br>
            <li><a href="#Terms"><i class="fa-solid fa-lock icon"></i> Terms and Policy Privacy</a></li><br>
            <li><a href="#"><i class="fa-solid fa-circle-user icon"></i> About Us</a></li><br>
            <li><a href="#Feedback"><i class="fa-solid fa-comment icon"></i> Feedback</a></li><br>
            <li><a href="#Contact"><i class="fa-solid fa-address-card icon"></i> Contact Us</a></li><br>
            <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket icon"></i> Logout</a></li><br>
        </ul>
    </div>

    <script>
        function show() {
            let display = document.getElementById("offmenu");

            if (display.style.display === "none" || display.style.display == "") {
                display.style.display = "block";
            } else {
                display.style.display = "none";
            }

        }
    </script>

    <!-- DASHBOARD -->
    <section id="dash" class="section">
        <img src="image/name.png" alt="name.png" class="image2">

    </section>

    <!-- Personal Details -->
    <section id="Details" class="section">

        <div>
            <table border='1' class="table">
                <tr style="height: 40px; background-color: #27374D; color: rgb(255 255 255);">
                    <th colspan="11">PERSONAL DETAILS</th>

                </tr>
                <tr>
                    <th>#</th>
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
                <tr>
                    <td><?php echo $user['ID']; ?></td>
                    <td><?php echo $user['F_name']; ?></td>
                    <td><?php echo $user['L_name']; ?></td>
                    <td><?php echo $user['Age']; ?></td>
                    <td><?php echo $user['Sex']; ?></td>
                    <td><?php echo $user['Date_Birth']; ?></td>
                    <td><?php echo $user['Address']; ?></td>
                    <td><?php echo $user['Contact_Number']; ?></td>
                    <td><?php echo $user['Email']; ?></td>
                    <td colspan="2"><a href="#"><button style="color:rgb(255, 255, 255); padding: 0px 25px 0px 25px; background-color: #526D82; border:none;"><i class="fa-solid fa-pen-to-square"></i></button></a></td>

                </tr>
            </table>
        </div>

    </section>

    <!-- Appointments -->
    <section id="Appointment" class="section">
        <?php
        $username = $_SESSION['username'];

        $sql = "SELECT appointments_details.ID, appointments_details.date, appointments_details.time,appointments_details.type, appointments_details.complaints, appointments_details.symptoms, registration.username
    FROM appointments_details
    LEFT JOIN registration ON appointments_details.ID = registration.ID
    WHERE registration.username = '$username'";

        $result = mysqli_query($connect, $sql);

        if (!$result) {
            die("Connection Failed: " . mysqli_connect_error());
        }
        $username = mysqli_fetch_assoc($result);
        ?>
        <div>
            <table border='1' class="table1">
                <tr style="height: 50px; background-color: #27374D; color: rgb(255 255 255);">
                    <th colspan="8">APPOINTMENTS</th>

                </tr>
                <tr>
                    <th>PATIENT ID</th>
                    <th>DATE</th>
                    <th>TIME</th>
                    <th>TYPE</th>
                    <th>COMPLAINTS</th>
                    <th>SYMPTOMS</th>
                    <th colspan="2">Action</th>
                </tr>
                <tr>
                    <td><?php echo $username['ID'] ?></td>
                    <td><?php echo $username['date'] ?></td>
                    <td><?php echo $username['time'] ?></td>
                    <td><?php echo $username['type'] ?></td>
                    <td><?php echo $username['complaints'] ?></td>
                    <td><?php echo $username['symptoms'] ?></td>
                    <td colspan="2"><a href="#"><button style="color:rgb(255, 255, 255); padding: 0px 25px 0px 25px; background-color: #526D82; border:none;"><i class="fa-solid fa-pen-to-square"></i></button></a></td>

                </tr>
            </table>
        </div>

    </section>
    <!-- Status -->
    <section id="Status" class="section">
        <?php
        $user = $_SESSION['username'];

        $sql = "SELECT patient_information.ID, appointments_details.status, registration.username 
    FROM ((patient_information
    INNER JOIN appointments_details ON patient_information.ID=appointments_details.ID)
    INNER JOIN registration ON patient_information.ID = registration.ID)
    WHERE registration.username='$user'";

        $result = mysqli_query($connect, $sql);

        if (!$result) {
            die("Connection Failed: " . mysqli_connect_error());
        }
        $row = mysqli_fetch_assoc($result);
        ?>
        <div style="background-color: rgb(255 255 255); height: 50px; width: 100%;">
            <table>
                <tr>
                    <th>Patient Id</th>
                    <th>Status</th>
                    <th>ACTION</th>
                </tr>
                <tr>
                    <td><?php echo $row['ID']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td><a href="cancelled.php?ID=<?php echo $row['ID'] ?>"><button>CANCEL</button></a></td>
                </tr>
            </table>
        </div>

    </section>
    <!-- Prescription  -->
    <section id="Prescription" class="section">
        <?php
        $user = $_SESSION['username'];

        $sql = "SELECT appointments_details.prescription, registration.username 
    FROM appointments_details
    INNER JOIN registration ON appointments_details.ID = registration.ID
    WHERE registration.username='$user'";

        $result = mysqli_query($connect, $sql);

        if (!$result) {
            die("Connection Failed: " . mysqli_connect_error());
        }
        $row = mysqli_fetch_assoc($result);
        ?>
        <div style="background-color: rgb(255 255 255); height: 50px; width: 100%;">
            <table>
                <tr>
                    <th>Prescription</th>
                </tr>

                <tr>
                    <td><?php echo $row['prescription']; ?></td>
                </tr>
            </table>
        </div>
    </section>

    <!-- Terms and Conditions -->
    <section id="Terms" class="section">

    </section>
    <!-- Feedback-->
    <section id="Feedback" class="section">
        <form action="" style="margin: 30px 0px 0px 120px; position: absolute;background: #f9f9f9;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2); padding: 20px 20px 20px 20px;">
            <h3 style="position: absolute; margin: 40px 0px 0px 105px">Feedback Form</h3>
            <br><br><br><br><br><br>
            <input type="text" placeholder="Name" required style="padding: 15px 150px 10px 2px;">
            <br><br>

            <input type="email" placeholder="Email" required style="padding: 15px 150px 10px 2px;">
            <br><br>

            <input type="text" placeholder="Message" required style="padding: 15px 150px 10px 2px;">
            <br><br>

            <input type="text" placeholder="Doctor Name" required style="padding: 15px 150px 10px 2px;">
            <br><br><br>

            <select name="rating" style="padding: 15px 170px 10px 2px;">
                <option value="Excellent">Excellent</option>
                <option value="Good">Good</option>
                <option value="Average">Average</option>
                <option value="Needs Improvement">Needs Improvement</option>
                <option value="Poor">Poor</option>
            </select>
            <br><br>

            <input type="submit" value="Submit FeedBack" name="submit" style="padding: 5px 100px 5px 105px; background-color: #27374D; color: #fff">
        </form>

        <!-- Start Feedback -->
        <!-- 1st -->
        <div style="position: absolute; margin: 30px 0px 0px 520px; border: 1px solid rgb(0 0 0); padding: 10px 22px 15px 25px; border-radius: 5%">
            <p style="border-bottom: 1px solid rgb(0 0 0);">
                "Dr. Priece is so nice! They gave me <br> this cool sticker and made my boo-
                <br>boo better!"
            </p>
            <p style="margin: 0px 0px 0px 180px">- Mixy Reyes</p>
        </div>

        <div style="position: absolute; margin: 30px 0px 0px 855px; border: 1px solid rgb(0 0 0); padding: 22px 10px 20px 15px; border-radius: 5%">
            <p style="border-bottom: 1px solid rgb(0 0 0);">
                "I was scared, but the doctor told a funny <br>joke, and I felt better after that!"</p>
            <p style="margin: 0px 0px 0px 150px">- James Black</p>
        </div>

        <div style="position: absolute; margin: 30px 0px 0px 1158px; border: 1px solid rgb(0 0 0); padding: 22px 20px 20px 20px; border-radius: 5%">
            <p style="border-bottom: 1px solid rgb(0 0 0);">
                "The doctor gave me a lollipop after <br> my shot, and it didn’t even hurt!"</p>
            <p style="margin: 0px 0px 0px 150px">- Roselyn Jabs</p>
        </div>
        <!-- 2nd -->
        <div style="position: absolute; margin: 200px 0px 0px 520px; border: 1px solid rgb(0 0 0); padding: 25px 10px 10px 15px; border-radius: 5%">
            <p style="border-bottom: 1px solid rgb(0 0 0);">
                "Dr. Bruce is a kind of superhero because <br> they make sick kids feel all better!"</p>
            <p style="margin: 0px 0px 0px 210px">- Reixtone Sy</p>
        </div>

        <div style="position: absolute; margin: 200px 0px 0px 860px; border: 1px solid rgb(0 0 0); padding: 20px 20px 15px 25px; border-radius: 5%">
            <p style="border-bottom: 1px solid rgb(0 0 0);">
                "I like seeing the doctor because <br> he always tells me how strong I am!"</p>
            <p style="margin: 0px 0px 0px 150px">- Veronica tiu</p>
        </div>

        <div style="position: absolute; margin: 200px 0px 0px 1155px; border: 1px solid rgb(0 0 0); padding: 10px 10px 10px 10px; border-radius: 5%">
            <p style="border-bottom: 1px solid rgb(0 0 0);">
                "The doctor explained everything to<br> me and let me listen to my heartbeat.<br> It was so cool!"</p>
            <p style="margin: 0px 0px 0px 150px">- Marie Gonzalez</p>
        </div>
        <!-- 3rd -->
        <div style="position: absolute; margin: 360px 0px 0px 520px;; border: 1px solid rgb(0 0 0); padding: 10px 32px 10px 35px; border-radius: 5%">
            <p style="border-bottom: 1px solid rgb(0 0 0);">
                "The doctor is extremely nice and <br> takes her time. She even asked<br> about my favorite cartoon!"</p>
            <p style="margin: 0px 0px 0px 150px">- Caleb Montero</p>
        </div>

        <div style="position: absolute; margin: 360px 0px 0px 860px; border: 1px solid rgb(0 0 0); padding: 10px 25px 10px 25px; border-radius: 5%">
            <p style="border-bottom: 1px solid rgb(0 0 0);">
                "Dr. Mandine gave me a high five <br> and said I was really brave<br> after my check-up!"</p>
            <p style="margin: 0px 0px 0px 150px">- Kittty Kids</p>
        </div>

        <div style="position: absolute; margin: 360px 0px 0px 1155px; border: 1px solid rgb(0 0 0); padding: 10px 10px 10px 10px; border-radius: 5%">
            <p style="border-bottom: 1px solid rgb(0 0 0);">
                "I want to be a doctor like<br> Dr.Yeshia when I grow up because<br> they help people!"</p>
            <p style="margin: 0px 0px 0px 150px">- Bruce Manzano</p>
        </div>
        <!-- End FeedBack -->
        <div style="position: absolute; margin: 500px 0px 0px 950px; ">
            <i class="fa-solid fa-arrow-left" style="font-size: 50px;"></i>
            <i class="fa-solid fa-arrow-right" style="font-size: 50px;"></i>
        </div>
    </section>


    <!-- Contact Details -->
    <section id="Contact" class="section">

        <form action="" style="margin: 0px 0px 0px 120px; position: absolute;background: #f9f9f9;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2); padding: 20px 20px 20px 20px;">
            <h3 style="position: absolute; margin: 20px 0px 0px 100px">Contact Form</h3>
            <br><br><br><br>
            <input type="text" placeholder="Name" required style="padding: 10px 150px 10px 2px;">
            <br><br>

            <input type="email" placeholder="Email" required style="padding: 10px 150px 10px 2px;">
            <br><br>

            <input type="text" placeholder="Subject" required style="padding: 10px 150px 10px 2px;">
            <br><br>

            <input type="text" placeholder="Message" required style="padding: 40px 150px 40px 2px;">
            <br><br><br>

            <input type="submit" value="Submit" name="submit" style="padding: 5px 132px 5px 133px;background-color: #27374D; color: #fff">
        </form>

        <div class="map-container">
            <h3>Location</h3>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3939.3484588180336!2d125.53160097483405!3d9.12296479094213!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3301a2cd6bc6f12b%3A0x7f1b82337ebd139a!2sA.%20Atega%20Street%2C%20Cabadbaran%20City%2C%20Agusan%20Del%20Norte!5e0!3m2!1sen!2sph!4v1743420336724!5m2!1sen!2sph"
                width="800" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>

        <div class="image6">
            <h3>Contact Us</h3>
            <p><i class="fa-solid fa-location-crosshairs"></i> A.Atega Street, Cabadbaran City, Agusan Del Norte</p>
            <p><i class="fa-regular fa-clock"></i> Open 8AM-5AM</p>
            <p><i class="fa-regular fa-calendar-check"></i> Monday-Friday</p>
            <img src="image/telephone-call.png" alt="telephone-call.png" class="image5">
            <p style="margin: 0px 0px 0px 25px"> (+63)9382907739</p>
        </div>

        <h3 style="position: absolute; margin: 520px 0px 0px 630px"> Social Media</h3>
        <div class="image4">
            <img src="image/facebook.png" alt="facebook.png" class="image3">
            <img src="image/google-plus.png" alt="facebook.png" class="image3">
            <img src="image/mail.png" alt="facebook.png" class="image3">
            <img src="image/telegram.png" alt="facebook.png" class="image3">
            <img src="image/twitter.png" alt="facebook.png" class="image3">
        </div>

        <footer>
            <div class="footer"></div>

        </footer>
    </section>

    <?php
    mysqli_close($connect);
    ?>
</body>

</html>
<?php
session_start();

// Check if user is already logged in using role-specific session variables
if (isset($_SESSION['doctor_username']) || isset($_SESSION['session_user']) || isset($_SESSION['username'])) {

    // Redirect based on which session variable is set
    if (isset($_SESSION['doctor_username'])) {
        header('Location: doctor_dashboard.php');
        exit();
    } elseif (isset($_SESSION['session_user'])) {
        header('Location: admin.php');
        exit();
    } elseif (isset($_SESSION['username'])) {
        header('Location: patient_dashboard.php');
        exit();
    }
}

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");
header("Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer classes
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

include 'connection.php';

if (isset($_POST['sub'])) {
    $email = $_POST['email'];

    // Check if email already exists
    $check = mysqli_query($connect, "SELECT * FROM `subscribe` WHERE `email` = '$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "You already subscribed!";
    } else {
        $sql = "INSERT INTO `subscribe`(`email`) VALUES ('$email')";
        $result = mysqli_query($connect, $sql);

        if ($result) {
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
                $mail->setFrom('parmindercristoria@gmail.com', 'CHABS Team');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Welcome to CHABS - Your Child`s Health Matters!';

                $mail->Body = "
                Hello,<br><br>
                
                Thank you for subscribing to <strong>CHABS</strong> (Child Health Appointment Booking and Medical Information System)!<br><br>
                
                We’re excited to have you as part of our community dedicated to improving child healthcare. As a subscriber, you'll receive:<br>
                <ul>
                  <li>Updates about child health and wellness</li>
                  <li>Reminders for your child’s medical appointments</li>
                  <li>Access to tips and articles from pediatric health professionals</li>
                  <li>News about our latest features and services</li>
                </ul>
                
                If you have any questions or need assistance, feel free to reach out to us anytime.<br><br>
                
                Stay tuned – we’re here to help you take better care of your child’s health.<br><br>
                
                Warm regards,<br>
                <b>CHABS Team</b><br>
                <small>Empowering families, one appointment at a time.</small>
                ";
                

                $mail->send();
                header('Location: dashboard.php#reviews');
                exit();
            } catch (Exception $e) {
                echo "Email failed. Error: {$mail->ErrorInfo}";
            }
        } else {
            echo "Failed to save email!";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device=width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE-Edge">
    <script>
        // Prevent back button
        window.history.forward();

        function noBack() {
            window.history.forward();
        }

        // Check session on page load
        window.onload = function() {
            <?php if (isset($_SESSION['session_user']) || isset($_SESSION['doctor_username']) || isset($_SESSION['username'])): ?>
                window.location.href = '<?php
                                        if (isset($_SESSION['session_user'])) echo "admin.php";
                                        elseif (isset($_SESSION['doctor_username'])) echo "doctor_dashboard.php";
                                        else echo "patient_dashboard.php";
                                        ?>';
            <?php endif; ?>
        }
    </script>
    <script src="../clinic_system/js/dashboard.js?<?php echo time(); ?>"></script>
    <link rel="stylesheet" href="../clinic_system/css/dashboard.css?<?php echo time(); ?>">
    <link rel="icon" type="image/png" sizes="64x64" href="../clinic_system/image/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans&family=Noto+Sans+JP&family=Noto+Sans+TC&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>chabs.dashboard</title>
</head>

<body onload="noBack();" onpageshow="if (event.persisted) noBack();" onunload="">
    <nav>
        <img src="../clinic_system/image/logo.png" alt="Logo" class="logo">
        <img src="../clinic_system/image/name1.png" alt="Logo" class="name">
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About Us</a></li>
            <li><a href="#faq">FAQ</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#terms">Terms/Condition</a></li>
            <li><a href="#reviews">Reviews</a></li>
            <?php if (isset($_SESSION['username'])): ?>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <li><a href="admin.php">Admin Dashboard</a></li>
                    <li><a href="manage_users.php">Manage Users</a></li>
                    <li><a href="manage_appointments.php">Manage Appointments</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php elseif ($_SESSION['role'] == 'doctor'): ?>
                    <li><a href="doctor_dashboard.php">Doctor Dashboard</a></li>
                    <li><a href="view_appointments.php">View Appointments</a></li>
                    <li><a href="manage_prescriptions.php">Manage Prescriptions</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php elseif ($_SESSION['role'] == 'patient'): ?>
                    <li><a href="patient_dashboard.php">Patient Dashboard</a></li>
                    <li><a href="book_appointment.php">Book Appointment</a></li>
                    <li><a href="view_prescriptions.php">View Prescriptions</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php endif; ?>
            <?php else: ?>
                <li><button><a href="registration.php" class="button">SIGN UP/LOG IN</a></button></li>
            <?php endif; ?>
        </ul>
    </nav>



    <!-- ================================================================================================================= -->


    <section id="home" class="section">
        <div class="container">
            <img src="../clinic_system/image/clinic.jpg" alt="Logo" class="clinic">
        </div>

        <div>
            <img src="../clinic_system/image/doctor.png" alt="Logo" class="doctor">
        </div>

        <img src="image/online.png" alt="online.png" class="img1">
        <div>
            <p class="tele background">Looking for an immediate check-up for your child? Book an appointment now at <strong>CHABS</strong>- your trusted provider of pediatric <strong>telemedicine</strong> services.</p>
        </div>

        <img src="image/physical.png" alt="physical.png" class="img2">
        <div>
            <p class="physical background1">Book a clinic visit for your child today at <strong>CHABS</strong> - caring hands, in-person care.</p>
        </div>
    </section>
    <!-- About -->
    <section id="about" class="section section1">
        <div class="background2">
        </div>
        <div class="container2"></div>

        <div>
            <img src="image/phone.png" alt="phone.png"
                style="position: absolute;
            width: 300px;
            height:300px;
            margin: -300px 0px 0px 180px;">
        </div>

        <div>
            <img src="image/info.png" alt="phone.png"
                style="position: absolute;
            width: 150px;
            height:300px;
            margin: -300px 0px 0px 1300px;">
        </div>

        <div>
            <p class="signup">Sign up now to ensure better care for your child!</p>
        </div>

        <div>
            <p class="user">Remember to complete your child information for the best care!
            </p>
        </div>

        <div>
            <h1 class="about">About Us</h1>
            <p class="sentence">Child Health Medical System is a platform that offers a convenient way for busy parents to
                book pediatric checkups through telemedicine or in-clinic visits. It offers features
                such as easy online booking, telemedicine and in-person visits, emergency consultations,
                prescription management, medical history records, and parenting health tips to help parents
                make informed decisions about their child's health care.</p>
        </div>
        <div class="us"></div>

        <div>
            <h1 class="mission">Mission</h1>
            <p class="sentence1">It is by providing easy, safe, and parent-friendly systems for online booking
                that we ensure all the kids would be getting medical attention in time, thus enabling easy
                retrieval of pediatric expertise for parents.</p>
        </div>

        <div>
            <h1 class="vision">Vision
            </h1>
            <p class="sentence2">That would make the practice of pediatrics easy, accessible,
                and stress-free for parents through the interface of technology and healthcare.
                Child Health Medical System guarantees every parent that health is no longer
                their responsibility alone, but their child's.</p>
        </div>
        <img src="image/flow.png" alt="png" class="image5">
    </section>

    <!-- FAQ -->
    <section id="faq" class="section section1">
        <div class="box"></div>
        <div class="container4"></div>
        <div class="container5"></div>
        <div class="container6"></div>

        <img src="image/chat.png" alt="chat.png" class="image6">
        <h1 class="faq">Frequently Asked Questions</h1>

        <!-- QUESTION 1 -->
        <div>
            <img src="image/down.png" alt="down.png" class="image8 image7" onclick="show()">
            <p class="ques1">1. An appointment for my child could be booked on the system in what manner?</p>
        </div>
        <div id="show2" style="display: none">
            <p class="sen1">
                To book an appointment, log in to your <strong>CHABS</strong> account,
                then navigate to "Appointments." Select from the available
                date, time, and either the pediatrician or service of your choice.
                Fill in the required information and click "Confirm Booking."
                A confirmation message and appointment summary will be sent to the account.
            </p>
        </div>

        <script>
            function show() {
                const show1 = document.getElementById("show2");
                if (show1.style.display === "none") {
                    show1.style.display = "block";
                } else {
                    show1.style.display = "none";
                }
            }
        </script>

        <!-- QUESTION 2 -->
        <div>
            <img src="image/down.png" alt="down.png" class="image9" onclick="show4()">
            <p class="ques2">2. To update or edit medical information concerning my child, can I do that after registering?
            </p>
        </div>
        <div id="show3" style="display: none">
            <p class="sen2">
                Yes, it is possible for you to update your child's medical information anytime.
                All you need to do is log in, go to "Medical Records" or "Profile," click "Edit,"
                make any changes, and "Save." It is very important to keep this information current
                so that the provider can provide appropriate care during each visit.
            </p>
        </div>

        <script>
            function show4() {
                const show1 = document.getElementById("show3");
                if (show1.style.display === "none") {
                    show1.style.display = "block";
                } else {
                    show1.style.display = "none";
                }
            }
        </script>

        <!-- QUESTION 3 -->
        <div>
            <img src="image/down.png" alt="down.png" class="image10" onclick="show5()">
            <p class="ques4">3. What is to be done once I forget my CHABS account password?
            </p>
        </div>
        <div id="show7" style="display: none">
            <p class="sen3">
                If you forget your password, click on the "Forgot Password?"
                link on the login page. Enter your registered email address,
                and you will receive a 4password reset link. Follow the instructions
                in the email to set a new password and regain access to your account.
            </p>
        </div>

        <script>
            function show5() {
                const show1 = document.getElementById("show7");
                if (show1.style.display === "none") {
                    show1.style.display = "block";
                } else {
                    show1.style.display = "none";
                }
            }
        </script>
    </section>

    <!-- Services -->
    <section id="services" class="section section1">
        <div class="serve"></div>

        <img src="image/connect.png" alt="connect.png" class="image1">
        <div class="serve1"></div>

        <div>
            <h1 class="head">ONLINE APPOINTMENT BOOKING</h1>
            <p class="sentence3">With a few clicks, one can book appointments for their child through
                our easy-to-use appointment booking system where preferred dates,
                times, and pediatricians are selected. </p>
        </div>
        <img src="image/services.png" alt="services.png" class="image11">
        <h1 class="services">SERVICES</h1>
        <div>
            <h1 class="head1">PEDIATRIC CONSULTATIONS</h1>
            <p class="sentence4">Video visit with pediatricians from your home.
                Our HIPAA-compliant telemedicine allows you to receive expert
                consultations, follow-ups for your child, and care without
                stepping into the clinic.</p>
        </div>
        <div>
            <h1 class="head2">TELEMEDICINE CONSULTATIONS</h1>
            <p class="sentence5">Our pediatric clinic provides expert pediatric treatment for infants, toddlers, and children. For periodic or urgent check-ups, our pediatricians offer consultations.</p>
        </div>

        <div>
            <h1 class="head3">MEDICAL RECORDS ACCESS</h1>
            <p class="sentence6">View and manage your child's medical history.
                All summaries of the appointments and prescriptions are
                archived for your convenience.</p>
        </div>

        <div>
            <h1 class="head4">HEALTH ADVICE & TIPS</h1>
            <p class="sentence7">Go on to receive trusted pediatric
                health tips and advice on our platform in support
                of your child's growth and wellness.</p>
        </div>

    </section>

    <!-- Terms -->
    <section id="terms" class="section section1">

        <img src="image/condition.png" alt="condition.png" class="condition">
        <div class="color"></div>
        <img src="image/chabs_phone.jpg" alt="chabs_phone.jpg" style="   position: absolute;
        width: 900px;
        height: 900px;
        margin: -60px 0px 0px 310px;">

        <img src="image/chabs_phone.jpg" alt="chabs_phone.jpg" style="  position: absolute;
        width: 800px;
        height: 800px;
        margin: 0px 0px 0px 670px;">
        <div class="color1"></div>

        <div>
            <h3 class="con" style="margin: 250px 0px 0px 620px;">Terms and Condition</h3>
            <P class="conditions_terms" style="  margin: 300px 620px 0px 620px;
                text-align: justify;
                font-size: 14px;"><strong>Telemedicine </strong>with CHABS offers confidentiality and privacy, but may
                not replace physical examinations. It's important to note that
                recording consultations without permission is prohibited and may
                lead to service interruption or legal action. CHABS does <strong>not provide
                    emergency services</strong>, so patients should contact a hospital or emergency
                service. Parents/guardians are responsible for all costs. Signing the
                form signifies acceptance of telemedicine terms.</P>
        </div>
        <img src="image/search.png" alt="search.png" class="search">

        <div>
            <h3 class="poli" style="margin: 200px 0px 0px 950px;">Policy and Privacy</h3>
            <p class="privacy" style="margin: 250px 320px 0px 950px;">The clinic is committed to protecting <strong>patient privacy</strong> by holding personal
                data transparently, purposefully, and proportionally. This includes <strong>data
                    management</strong> in Child Health Appointment Booking and the Medical Information
                System, both online and in-clinic. Data subjects include individuals, and
                <strong>data sharing </strong> involves transferring data to third parties. The clinic's data
                includes personal, medical, appointment, payment, and online activity. Data
                subjects have rights to be informed, access, rectify, delete, object to processing,
                and portability. Data retention and disposal are limited to legal requirements, and
                security measures include encryption, security audits, restricted access, and breach
                protocols.
            </p>
        </div>


    </section>
    <!-- Reviews -->
    <section id="reviews" class="section section1">
        <div class="footer"></div>

        <div class="icons2"><i class="fa-solid fa-envelope"></i> chabs@gmail.com<br>
            <i class="fa-solid fa-phone"></i> (+63) 938 290 7739
        </div>

        <div class="icons3">
            <i class="fa-solid fa-location-dot"></i> A.Atega, Street, Cabadbaran City Agusan, Del Norte
            <br><br>

            <form action="" method="POST">
                <strong>Subscribe More Info</strong> <br>
                <i class="fa-solid fa-envelope"></i> <input type="email" placeholder="chabs@gmail.com" name="email" class="email" style="border-radius: 2px;"><br><br>
                <button class="p" name="sub"><strong>Subscribe</strong></button>
            </form>
        </div>

        <div class="footer1"></div>
        <div class="footer2"></div>
        <div class="icons">
            <a href="https://www.facebook.com/"><i class="fa-brands fa-facebook icon" onmouseover="this.style.color='white';" onmouseout="this.style.color='#102E50';"></i></a>
            <a href="https://www.instagram.com/"><i class="fa-brands fa-instagram icon" onmouseover="this.style.color='white';" onmouseout="this.style.color='#102E50';"></i></a>
            <a href="https://x.com/"><i class="fa-brands fa-twitter icon" onmouseover="this.style.color='white';" onmouseout="this.style.color='#102E50';"></i></a>
            <a href="https://mail.google.com/"><i class="fa-brands fa-google-plus icon" onmouseover="this.style.color='white';" onmouseout="this.style.color='#102E50';"></i></a>
            <div class="footer3">
                &copy; Child health Appointment Booking & Medical Information System, All Rights Reserved.
            </div>

            <div class="carousel">
                <button class="arrow" onclick="prevSlide()">&#8592;</button>

                <div class="testimonial-container">
                    <div class="testimonial-slider" id="slider">


                        <div class="testimonial">
                            <p>⭐⭐⭐⭐⭐</p>
                            <p>"The doctor talked to me on Mommy's phone and made me laugh! I got better real fast."
                            </p>
                            <h3>– Samantha, 6 years old</h3>
                        </div>

                        <div class="testimonial">
                            <p>⭐⭐⭐⭐⭐</p>
                            <p>"CHABS is cool! I stayed in my room and the doctor talked to me like a friend."
                            </p>
                            <h3>– Micah, 7 years old
                            </h3>
                        </div>

                        <div class="testimonial">
                            <p>⭐⭐⭐⭐☆</p>
                            <p>"I showed my doctor my superhero Band-Aid and he said I'm very brave!"
                            </p>
                            <h3>– Liam, 6 years old
                            </h3>
                        </div>

                        <div class="testimonial">
                            <p>⭐⭐⭐⭐⭐
                            </p>
                            <p>"We had a video call and the pedia doctor made a heart with her hands! I feel better now."
                            <h3>– Isla, 4 years old
                            </h3>
                        </div>

                        <div class="testimonial">
                            <p>⭐⭐⭐⭐⭐</p>
                            <p>"I like my clinic because I can stay in my blanket and still talk to the doctor."
                            </p>
                            <h3>– Gabriel, 8 years old
                            </h3>
                        </div>

                        <div class="testimonial">
                            <p>⭐⭐⭐⭐⭐</p>
                            <p>"I saw my doctor on Mommy's phone and she had a smiley face mask! She helped my itchy skin."
                            </p>
                            <h3>– Sophie, 6 years old
                            </h3>
                        </div>

                        <div class="testimonial">
                            <p>⭐⭐⭐⭐☆
                            </p>
                            <p>"The clinic online check-up was fast. My cough is gone now and I got to color while waiting!"
                            </p>
                            <h3>– Nina, 5 years old
                            </h3>
                        </div>

                        <div class="testimonial">
                            <p>⭐⭐⭐⭐⭐</p>
                            <p>"I didn't want to go out because it was raining, but the clinic called me on video! So easy."
                            </p>
                            <h3>– Olivia, 6 years old
                            </h3>
                        </div>

                        <div class="testimonial">
                            <p>⭐⭐⭐⭐⭐</p>
                            <p>"My tummy hurt and I talked to the doctor using Daddy's tablet. She was really kind!"
                            </p>
                            <h3>– Elijah, 7 years old
                            </h3>
                        </div>

                        <div class="testimonial">
                            <p>⭐⭐⭐⭐☆
                            </p>
                            <p>"The CHABS doctor let me bring my stuffed giraffe to the call. She even said hi to it!"
                            </p>
                            <h3>– Noelle, 5 years old
                            </h3>
                        </div>

                    </div>
                </div>

                <button class="arrow" onclick="nextSlide()">&#8594;</button>
            </div>

            <script>
                // Start at the first testimonial (index 0)
                let currentSlideIndex = 0;

                // Get the container that holds all testimonial cards
                const testimonialSlider = document.getElementById('slider');

                // Count how many testimonial cards are inside the slider
                const totalTestimonials = testimonialSlider.children.length;

                // This function updates the visible slide based on the current index
                function showCurrentSlide() {
                    // Move the slider to the left by 320px for each slide
                    const slideWidth = 320; // includes 300px width + 20px margin
                    const offset = currentSlideIndex * slideWidth;

                    // Apply the transform to slide the testimonials
                    testimonialSlider.style.transform = `translateX(-${offset}px)`;
                }

                // When right arrow is clicked
                function nextSlide() {
                    // Only move to next if not at the last testimonial
                    if (currentSlideIndex < totalTestimonials - 1) {
                        currentSlideIndex++; // go to next
                        showCurrentSlide(); // update view
                    }
                }

                // When left arrow is clicked
                function previousSlide() {
                    // Only move back if not at the first testimonial
                    if (currentSlideIndex > 0) {
                        currentSlideIndex--; // go to previous
                        showCurrentSlide(); // update view
                    }
                }

                // Rename functions in the HTML to match these:
                window.prevSlide = previousSlide;
                window.nextSlide = nextSlide;
            </script>

    </section>
</body>

</html>
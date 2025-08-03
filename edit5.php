<?php
session_start();
include 'connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $username = $_SESSION['username'];

    $sql = "SELECT patient_information.ID, patient_information.F_name, patient_information.L_name, patient_information.Age, patient_information.Sex, patient_information.Date_Birth, patient_information.Address, patient_information.Contact_Number, patient_information.Email, registration.username
            FROM patient_information
            INNER JOIN registration ON patient_information.ID = registration.ID
            WHERE registration.username = '$username'";

    $result = mysqli_query($connect, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
    } else {
        echo "No patient information found.";
        exit();
    }
}


// Update patient data
if (isset($_POST['update'])) {
    $id = $_POST['ID'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $date = $_POST['date'];
    $add = $_POST['add'];
    $num = $_POST['num'];
    $email = $_POST['email'];

    $sql = "UPDATE patient_information SET 
                F_name = '$fname', 
                L_name = '$lname', 
                Age = '$age', 
                Sex = '$sex', 
                Date_Birth = '$date', 
                Address = '$add', 
                Contact_Number = '$num', 
                Email = '$email' 
            WHERE ID = '$id'";
    $result = mysqli_query($connect, $sql);

    if ($result) {
        header('Location: patient_dashboard.php');
        exit();
    } else {
        die("Update Failed: " . mysqli_error($connect));
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie-edge" />
    <link rel="stylesheet" href="css/patient_info.css" />
    <script src="js/patient_info.js"></script>
    <title>Edit Patient Information</title>
    <link rel="icon" type="image/png" href="image/CHABS_LOGO.png">
</head>

<body>
    <section>
        <form method="POST">
            <h1>EDIT PATIENT DETAILS</h1>
            <p>Update the patient information below.</p>

            <input type="hidden" name="ID" value="<?php echo $user['ID']; ?>">

            <label>First Name: </label><br>
            <input type="text" placeholder="e.g Antonio" name="fname" value="<?php echo $user['F_name']; ?>" required>
            <br><br>

            <label>Last Name: </label><br>
            <input type="text" placeholder="e.g Luna" name="lname" value="<?php echo $user['L_name']; ?>" required>
            <br><br>

            <label>Age: </label><br>
            <select name="age" required>
                <option value="1 month" <?php echo ($user['Age'] == '1 month') ? 'selected' : ''; ?>>1 month</option>
                <option value="2 months" <?php echo ($user['Age'] == '2 months') ? 'selected' : ''; ?>>2 months</option>
                <option value="3 months" <?php echo ($user['Age'] == '3 months') ? 'selected' : ''; ?>>3 months</option>
                <option value="4 months" <?php echo ($user['Age'] == '4 months') ? 'selected' : ''; ?>>4 months</option>
                <option value="5 months" <?php echo ($user['Age'] == '5 months') ? 'selected' : ''; ?>>5 months</option>
                <option value="6 months" <?php echo ($user['Age'] == '6 months') ? 'selected' : ''; ?>>6 months</option>
                <option value="7 months" <?php echo ($user['Age'] == '7 months') ? 'selected' : ''; ?>>7 months</option>
                <option value="8 months" <?php echo ($user['Age'] == '8 months') ? 'selected' : ''; ?>>8 months</option>
                <option value="9 months" <?php echo ($user['Age'] == '9 months') ? 'selected' : ''; ?>>9 months</option>
                <option value="10 months" <?php echo ($user['Age'] == '10 months') ? 'selected' : ''; ?>>10 months</option>
                <option value="11 months" <?php echo ($user['Age'] == '11 months') ? 'selected' : ''; ?>>11 months</option>
                <option value="1 y/o" <?php echo ($user['Age'] == '1 y/o') ? 'selected' : ''; ?>>1 y/o</option>
                <option value="2 yrs/o" <?php echo ($user['Age'] == '2 yrs/o') ? 'selected' : ''; ?>>2 yrs/o</option>
                <option value="3 yrs/o" <?php echo ($user['Age'] == '3 yrs/o') ? 'selected' : ''; ?>>3 yrs/o</option>
                <option value="4 yrs/o" <?php echo ($user['Age'] == '4 yrs/o') ? 'selected' : ''; ?>>4 yrs/o</option>
                <option value="5 yrs/o" <?php echo ($user['Age'] == '5 yrs/o') ? 'selected' : ''; ?>>5 yrs/o</option>
                <option value="6 yrs/o" <?php echo ($user['Age'] == '6 yrs/o') ? 'selected' : ''; ?>>6 yrs/o</option>
                <option value="7 yrs/o" <?php echo ($user['Age'] == '7 yrs/o') ? 'selected' : ''; ?>>7 yrs/o</option>
                <option value="8 yrs/o" <?php echo ($user['Age'] == '8 yrs/o') ? 'selected' : ''; ?>>8 yrs/o</option>
                <option value="9 yrs/o" <?php echo ($user['Age'] == '9 yrs/o') ? 'selected' : ''; ?>>9 yrs/o</option>
                <option value="10 yrs/o" <?php echo ($user['Age'] == '10 yrs/o') ? 'selected' : ''; ?>>10 yrs/o</option>
                <option value="11 yrs/o" <?php echo ($user['Age'] == '11 yrs/o') ? 'selected' : ''; ?>>11 yrs/o</option>
                <option value="12 yrs/o" <?php echo ($user['Age'] == '12 yrs/o') ? 'selected' : ''; ?>>12 yrs/o</option>
                <option value="13 yrs/o" <?php echo ($user['Age'] == '13 yrs/o') ? 'selected' : ''; ?>>13 yrs/o</option>
                <option value="14 yrs/o" <?php echo ($user['Age'] == '14 yrs/o') ? 'selected' : ''; ?>>14 yrs/o</option>
                <option value="15 yrs/o" <?php echo ($user['Age'] == '15 yrs/o') ? 'selected' : ''; ?>>15 yrs/o</option>
                <option value="16 yrs/o" <?php echo ($user['Age'] == '16 yrs/o') ? 'selected' : ''; ?>>16 yrs/o</option>
                <option value="17 yrs/o" <?php echo ($user['Age'] == '17 yrs/o') ? 'selected' : ''; ?>>17 yrs/o</option>
                <option value="18 yrs/o" <?php echo ($user['Age'] == '18 yrs/o') ? 'selected' : ''; ?>>18 yrs/o</option>
            </select>

            <br><br>

            <label>Sex: </label><br>
            <select name="sex" required>
                <option value="Female" <?php echo ($user['Sex'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                <option value="Male" <?php echo ($user['Sex'] == 'Male') ? 'selected' : ''; ?>>Male</option>
            </select>
            <br><br>

            <label>Address: </label><br>
            <input type="text" name="add" value="<?php echo $user['Address']; ?>" required>
            <br><br>

            <label>Date of Birth: </label><br>
            <input type="Date" name="date" value="<?php echo $user['Date_Birth']; ?>" required>
            <br><br>

            <label>Contact: </label><br>
            <input type="tel" placeholder="+63" name="num" value="<?php echo $user['Contact_Number']; ?>" required>
            <br><br>

            <label>Email: </label><br>
            <input type="email" name="email" value="<?php echo $user['Email']; ?>" required>
            <br><br>

            <input type="checkbox" name="terms" id="termsCheckbox" required>
            <label for="termsCheckbox">
                I have read, understood, and accepted the
                <a href="#" onclick="showterms()">Terms & Conditions</a> and
                <a href="#" onclick="policy()">Privacy Policy</a>.
            </label>
            <br><br>

            <div id="terms" class="div1">
                <div>
                    <p>
                        <strong>AUTHORIZATION AND PERMISSION FORM FOR TELEMEDICINE AND IN-PERSON CONSULTATIONS</strong>
                        <br><br>
                        <strong>Objective</strong>
                        <br>
                        This form authorizes remote and in-person consultations with the Child Health Appointment Booking and Medical Information System (CHABS) pediatricians. The initiative allows parents/guardians to seek healthcare advice for children by coordinating physical and virtual consultations.
                        What to Expect
                        During the consultation, the physician may:
                        Ask about the child's medical history, tests, and other health information.
                        Conduct online examinations with advice for a physical visit if so required for virtual consultations.
                        Undergo a physical examination, lab tests, and further medical evaluation using in-clinic visits.
                        Record sessions for purposes of quality assurance, training, and legal.
                        Appointments for follow-ups, prescriptions, and scheduling can be done on CHABS.
                        <br><br>
                        <strong>Privacy and confidentiality</strong>
                        <br>
                        Through CHABS, you thereby consent to the sharing of your child's medical information with a pediatrician and authorized clinic personnel for medical purposes. It does not divulge any such personnel or personal data without consent except where provided by law or during medical research purposes using anonymized data.
                        <br><br>
                        <strong>Risks and Limitations</strong>
                        <br>
                        Telemedicine is intended to replace actual face-to-face interactions, and therefore it will inform the doctor if an in-person visit is essential.
                        Also, clinic visits would provide you with a personal physical exam, wherein blood tests and referrals may be needed at best, yet going on without hospitalization.
                        Technical hindrances like poor internet connectivity may also hamper virtual consultation.
                        <br><br>
                        <strong>Recording Policy/Data Protection</strong>
                        <br>
                        Patients are not allowed to record their consultations without permission in writing from the doctor. The unauthorized recording shall result in suspension from services or an appropriate legal action.
                        Patient medical records and consultation information will be stored safely, with access granted only to duly authorized personnel.
                        <br><br>
                        <strong>Service Disclaimer</strong>
                        <br>
                        CHABS is not designed for emergencies. Visit the nearest hospital for urgent care or contact emergency services.
                        CHABS provides appointment scheduling and consultations without necessarily giving any medical treatment.
                        <br><br>
                        <strong>Consent and Financial Agreement</strong>
                        <br>
                        You can revoke consent at any time without affecting subsequent medical treatments.
                        Costs incurred for consultations, laboratory tests, and prescriptions shall be borne by the parent/guardian.
                        CHABS will be transparent regarding billing and will communicate costs before availing of the services.
                        <br><br>
                        <strong>Acknowledgment</strong>
                        <br>
                        By signing below, you agree to understand and act according to the terms related to telemedicine or face-to-face medical service through CHABS.
                    </p>
                    <button onclick="hideModal()">ACCEPT</button>
                    <br><br>
                </div>
            </div>

            <div id="condition" class="div2">
                <div>
                    <p>
                        <strong>Privacy Statement for Child Health</strong>
                        <br><br>
                        <strong>INTRODUCTION</strong>
                        <br><br>
                        This Privacy Statement is adopted in compliance with Republic Act No. 10173, or the Data Privacy Act of 2012 (DPA), its Implementing Rules and Regulations, and other relevant policies, including issuances of the National Privacy Commission (NPC). [Clinic Name] respects and values your data privacy rights and ensures that all personal data collected from patients, clients, and users are processed in adherence to the general principles of transparency, legitimate purpose, and proportionality.
                        <br><br>
                        <strong>SCOPE</strong>
                        <br><br>
                        This Privacy Statement outlines [Clinic Name]'s policies regarding the collection, use, storage, sharing, and disposal of personal data processed by the clinic in connection with its Child Health Appointment Booking and Medical Information System (for both physical clinics and online booking). This system is designed to streamline appointment scheduling, manage medical records, and enhance patient care.
                        Child Health reserves the right to amend this Privacy Statement to comply with future developments in data privacy regulations and to reflect changes in the clinic's policies or data processing activities.
                        <br><br>
                        <strong>DEFINITION OF TERMS</strong>
                        <br><br>
                        - Anonymization: Processing data to render it unidentifiable to the data subject.
                        - Consent: Freely given, specific, and informed agreement by the data subject to the collection and processing of their personal data.
                        - Data Subject: An individual whose personal data is processed (e.g., patients, parents/guardians, or users of the system).
                        - Data Sharing: Disclosure or transfer of personal data to a third party, excluding outsourcing.
                        - Processing: Any operation performed on personal data, including collection, storage, use, and disposal.
                        - Personal Data: Any information that identifies or can be used to identify an individual (e.g., name, contact details, medical history).
                        - Sensitive Personal Information: Includes health records, genetic data, and other sensitive information as defined by the DPA.
                        <br><br>
                        <strong>We collect the following personal data from patients and users:</strong>
                        <br><br>
                        - Personal Information: Name, address, contact details, and government-issued IDs.
                        - Medical Information: Health history, medical examinations, diagnostic results, and treatment records.
                        - Appointment Details: Date, time, and purpose of appointments.
                        - Payment Information: Credit card, debit card, or electronic payment details (for online bookings).
                        - Online Activity: IP addresses, browsing behavior, and interactions with our website or app.
                        <br><br>
                        <strong>Purposes of Data Collection:</strong>
                        <br><br>
                        - To schedule and manage appointments (both physical and online).
                        - To maintain accurate medical records for effective patient care.
                        - To process payments for services rendered.
                        - To communicate with patients regarding appointments, follow-ups, and clinic updates.
                        - To comply with legal and regulatory requirements.
                        <br><br>
                        <strong>DATA SHARING AND DISCLOSURE</strong>
                        <br><br>
                        We do not sell or disclose personal data to third parties without consent, except in the following cases:
                        - To healthcare providers involved in the patient's treatment.
                        - To third-party service providers (e.g., cloud storage, payment processors) under strict confidentiality agreements.
                        - When required by law or to protect the rights, property, or safety of the clinic, its patients, or the public.
                        <br><br>
                        <strong>RIGHTS OF DATA SUBJECTS</strong>
                        <br><br>
                        As a data subject, you have the following rights:
                        1. Right to Be Informed: To know how your personal data is being processed.
                        2. Right to Access: To request a copy of your personal data.
                        3. Right to Rectification: To correct inaccurate or incomplete data.
                        4. Right to Erasure: To request the deletion of your data under certain conditions.
                        5. Right to Object: To object to the processing of your data.
                        6. Right to Data Portability: To request the transfer of your data to another organization.
                        <br><br>
                        <strong>DATA RETENTION AND DISPOSAL</strong>
                        <br><br>
                        We retain personal data only for as long as necessary to fulfill the purposes for which it was collected or as required by law. Data is securely disposed of through shredding (physical records) or permanent deletion (electronic records).
                        <br><br>
                        <strong>DATA SECURITY</strong>
                        <br><br>
                        We implement reasonable and appropriate security measures to protect personal data, including:
                        - Encryption of data during transmission and storage.
                        - Regular security audits and vulnerability assessments.
                        - Restricted access to personal data by authorized personnel only.
                        - Data breach protocols to address and mitigate security incidents.
                        <br><br>
                        <strong>DATA PROTECTION OFFICER (DPO)</strong>
                        <br><br>
                        To oversee our data privacy compliance, we have appointed a Data Protection Officer (DPO). For any concerns or inquiries, please contact:
                        Name: Maria Santos
                        Email: dpo@childhealthclinic.com
                        Phone: 09544331409
                        <br><br>
                        <strong>CHANGES TO THIS PRIVACY STATEMENT</strong>
                        <br><br>
                        We may update this Privacy Statement periodically to reflect changes in our practices or legal requirements. The latest version will always be available on our website or clinic system.
                        <br><br>
                        <strong>CONTACT US</strong>
                        <br><br>
                        For questions or concerns about this Privacy Statement or our data practices, please contact us at:
                        Email: chabs@gmail.com
                        Phone: 09544331409
                        <br><br>
                        <strong>Key Changes for Your Clinic System</strong>
                        <br><br>
                        1. Clinic-Specific Context: Tailored the language to reflect a clinic environment (e.g., child health, appointment booking, medical records).
                        2. Online and Physical Services: Highlighted the dual nature of the system (physical clinic and online booking).
                        3. Simplified Language: Made the document more accessible to patients and users.
                        4. Focus on Medical Data: Emphasized the handling of sensitive medical information in compliance with the DPA.
                    </p>
                    <button onclick="hide()">ACCEPT</button>
                    <br><br>
                </div>
            </div>

            <input type="submit" value="Update" name="update" required>
        </form>
        <a href="doc_dash.php#patient"><button>Cancel</button></a>
    </section>
</body>

</html>
<?php mysqli_close($connect); ?>
<?php
session_start();

if (isset($_SESSION['username'])) {
    header('location: appointment.php');
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="../clinic_system/css/patient.css">
    <script src="../clinic_system/js/patient.js"></script>
    <title>patient.information</title>
    <link rel="icon" type="image/png" href="image/CHABS_LOGO.png">
</head>

<body>
    <section>
        <form action="db_patient_info.php" method="POST" class="div">
            <h1 class="header">PATIENT DETAILS</h1>
            <p class="sen1">Patient details are required for your medical record. Please fill in all the details below.</p>

            <label >First Name </label><br>
            <input type="text" placeholder="e.g Antonio" name='fname' required class="name">

            <label class="name1">Last Name </label>
            <input type="text" placeholder="e.g Luna" name='lname' required class="name2">
            <br><br>

            <label>Age </label><br>
            <select name="age" required class="age">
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
                <option value="1 y/o">1 yr/o</option>
                <option value="2 yrs/o">2 yrs/o</option>
                <option value="3 yrs/o">3 yrs/o</option>
                <option value="4 yrs/o">4 yrs/o</option>
                <option value="5 yrs/o">5 yrs/o</option>
                <option value="6 yrs/o">6 yrs/o</option>
                <option value="7 yrs/o">7 yrs/o</option>
                <option value="8 yrs/o">8 yrs/o</option>
                <option value="9 yrs/o">9 yrs/o</option>
                <option value="10 yrs/o">10 yrs/o</option>
                <option value="11 yrs/o">11 yrs/o</option>
                <option value="12 yrs/o">12 yrs/o</option>
                <option value="13 yrs/o">13 yrs/o</option>
                <option value="14 yrs/o">14 yrs/o</option>
                <option value="15 yrs/o">15 yrs/o</option>
                <option value="16 yrs/o">16 yrs/o</option>
                <option value="17 yrs/o">17 yrs/o</option>
                <option value="18 yrs/o">18 yrs/o</option>
            </select>


            <label>Sex: </label>
            <select name="sex" required class="sex">
                <option value="Female">Female</option>
                <option value="Male">Male</option>
            </select>
            <br><br>

            <label>Address: </label>
            <input type="text" name='add' required>


            <label>Date of Birth: </label>
            <input type="date" name='date' required>
            <br><br>

            <label>Contact: </label>
            <input type="tel" placeholder="+63" name='num' required>


            <label>Email: </label>
            <input type="email" name="email" required>
            <br><br>

            <input type="checkbox" name="terms" id="termsCheckbox" required>
            <label for="termsCheckbox">
                I have read, understood, and accepted the
                <a href="#" onclick="showterms()">Terms & Conditions</a> and
                <a href="#" onclick="policy()">Privacy Policy</a>.
            </label>
            <br><br>

            <div id="terms" class="div1" style="display: none;">
                <div>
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
                    <button onclick="hideModal(); return false;">ACCEPT</button>
                </div>
            </div>

            <div id="condition" class="div2" style="display: none;">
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
                        This Privacy Statement outlines [Clinic Name]’s policies regarding the collection, use, storage, sharing, and disposal of personal data processed by the clinic in connection with its Child Health Appointment Booking and Medical Information System (for both physical clinics and online booking). This system is designed to streamline appointment scheduling, manage medical records, and enhance patient care.
                        Child Health reserves the right to amend this Privacy Statement to comply with future developments in data privacy regulations and to reflect changes in the clinic’s policies or data processing activities.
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
                        - To healthcare providers involved in the patient’s treatment.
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
                        For questions about this Privacy Statement or our data practices, contact us at:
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
                    <br>
                    <button onclick="hide(); return false;">ACCEPT</button>
                </div>
            </div>

            <input type="submit" value="Continue" name="con" required>
        </form>
    </section>

    <script>
        // Show Terms & Conditions modal
        function showterms() {
            document.getElementById("terms").style.display = "block";
        }

        // Hide Terms & Conditions modal
        function hideModal() {
            document.getElementById("terms").style.display = "none";
        }

        // Show Privacy Policy modal
        function policy() {
            document.getElementById("condition").style.display = "block";
        }

        // Hide Privacy Policy modal
        function hide() {
            document.getElementById("condition").style.display = "none";
        }
    </script>

</body>

</html>
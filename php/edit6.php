<?php

session_start();

include 'connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM `complaints` WHERE ID= $id";
    $result = mysqli_query($connect, $sql);

    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $cause = $_POST['cause'];
    $symptoms = $_POST['symptoms'];
    $duration = $_POST['duration'];
    $severity = $_POST['severity'];

    $sql = "UPDATE `complaints` SET `cause`='$cause', `symptoms`='$symptoms',`duration`='$duration',`severity`='$severity' WHERE ID = $id";
    $result = mysqli_query($connect, $sql);

    if ($result) {
        header('location: admin.php#complaints');
        exit();
    } else {
        die("Connection Failed: " . mysqli_connect_error());
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Complaint</title>
    <link rel="icon" type="image/png" href="image/logo.png">
    <link rel="stylesheet" href="css/patient_info.css" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
                url('image/clinic.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .floating-window {
            background: rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2rem;
            width: 90%;
            max-width: 500px;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #222;
        }

        label {
            display: block;
            margin-top: 1rem;
            font-weight: 600;
        }

        select {
            width: 100%;
            padding: 0.6rem;
            margin-top: 0.5rem;
            border: none;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.9);
        }

        button {
            width: 100%;
            padding: 0.75rem;
            margin-top: 1.5rem;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="floating-window">
        <form method="POST">
            <h2>Edit Complaint</h2>

            <label for="cause">Cause</label>
            <select name="cause">
                <option value="Influenza" <?php if ($row['cause'] == 'Influenza') echo 'selected'; ?>>Influenza</option>
                <option value="COVID-19" <?php if ($row['cause'] == 'COVID-19') echo 'selected'; ?>>COVID-19</option>
                <option value="Malaria" <?php if ($row['cause'] == 'Malaria') echo 'selected'; ?>>Malaria</option>
                <option value="Dengue" <?php if ($row['cause'] == 'Dengue') echo 'selected'; ?>>Dengue</option>
                <option value="UTI" <?php if ($row['cause'] == 'UTI') echo 'selected'; ?>>UTI</option>
                <option value="Pneumonia" <?php if ($row['cause'] == 'Pneumonia') echo 'selected'; ?>>Pneumonia</option>
                <option value="Tonsillitis" <?php if ($row['cause'] == 'Tonsillitis') echo 'selected'; ?>>Tonsillitis</option>
                <option value="Anemia" <?php if ($row['cause'] == 'Anemia') echo 'selected'; ?>>Anemia</option>
                <option value="Hypothyroidism" <?php if ($row['cause'] == 'Hypothyroidism') echo 'selected'; ?>>Hypothyroidism</option>
                <option value="Chronic Fatigue Syndrome" <?php if ($row['cause'] == 'Chronic Fatigue Syndrome') echo 'selected'; ?>>Chronic Fatigue Syndrome</option>
                <option value="Diabetes" <?php if ($row['cause'] == 'Diabetes') echo 'selected'; ?>>Diabetes</option>
                <option value="Depression" <?php if ($row['cause'] == 'Depression') echo 'selected'; ?>>Depression</option>
                <option value="Viral Infection" <?php if ($row['cause'] == 'Viral Infection') echo 'selected'; ?>>Viral Infection</option>
                <option value="Fibromyalgia" <?php if ($row['cause'] == 'Fibromyalgia') echo 'selected'; ?>>Fibromyalgia</option>
                <option value="Arthritis" <?php if ($row['cause'] == 'Arthritis') echo 'selected'; ?>>Arthritis</option>
                <option value="Inflammation" <?php if ($row['cause'] == 'Inflammation') echo 'selected'; ?>>Inflammation</option>
                <option value="Injury" <?php if ($row['cause'] == 'Injury') echo 'selected'; ?>>Injury</option>
                <option value="Cellulitis" <?php if ($row['cause'] == 'Cellulitis') echo 'selected'; ?>>Cellulitis</option>
                <option value="Kidney Disease" <?php if ($row['cause'] == 'Kidney Disease') echo 'selected'; ?>>Kidney Disease</option>
                <option value="Congenital Heart Defect" <?php if ($row['cause'] == 'Congenital Heart Defect') echo 'selected'; ?>>Congenital Heart Defect</option>
                <option value="Gastroenteritis" <?php if ($row['cause'] == 'Gastroenteritis') echo 'selected'; ?>>Gastroenteritis</option>
                <option value="Hepatitis" <?php if ($row['cause'] == 'Hepatitis') echo 'selected'; ?>>Hepatitis</option>
                <option value="Cancer" <?php if ($row['cause'] == 'Cancer') echo 'selected'; ?>>Cancer</option>
                <option value="Anorexia Nersvosa" <?php if ($row['cause'] == 'Anorexia Nersvosa') echo 'selected'; ?>>Anorexia Nersvosa</option>
                <option value="Asthma" <?php if ($row['cause'] == 'Asthma') echo 'selected'; ?>>Asthma</option>
                <option value="Acute Bronchitis" <?php if ($row['cause'] == 'Acute Bronchitis') echo 'selected'; ?>>Acute Bronchitis</option>
                <option value="Tuberculosis" <?php if ($row['cause'] == 'Tuberculosis') echo 'selected'; ?>>Tuberculosis</option>
                <option value="Rhinovirus Infection" <?php if ($row['cause'] == 'Rhinovirus Infection') echo 'selected'; ?>>Rhinovirus Infection</option>
                <option value="Allergic Rhinitis" <?php if ($row['cause'] == 'Allergic Rhinitis') echo 'selected'; ?>>Allergic Rhinitis</option>
                <option value="Streptococcal Pharyngitis" <?php if ($row['cause'] == 'Streptococcal Pharyngitis') echo 'selected'; ?>>Streptococcal Pharyngitis</option>
                <option value="Bronchiolitis" <?php if ($row['cause'] == 'Bronchiolitis') echo 'selected'; ?>>Bronchiolitis</option>
                <option value="Heart Failure" <?php if ($row['cause'] == 'Heart Failure') echo 'selected'; ?>>Heart Failure</option>
                <option value="Pleurisy" <?php if ($row['cause'] == 'Pleurisy') echo 'selected'; ?>>Pleurisy</option>
                <option value="Heart Attack" <?php if ($row['cause'] == 'Heart Attack') echo 'selected'; ?>>Heart Attack</option>
                <option value="Costochondritis" <?php if ($row['cause'] == 'Costochondritis') echo 'selected'; ?>>Costochondritis</option>
                <option value="Migraine" <?php if ($row['cause'] == 'Migraine') echo 'selected'; ?>>Migraine</option>
                <option value="Sinusitis" <?php if ($row['cause'] == 'Sinusitis') echo 'selected'; ?>>Sinusitis</option>
                <option value="Tension Headache" <?php if ($row['cause'] == 'Tension Headache') echo 'selected'; ?>>Tension Headache</option>
                <option value="Meningitis" <?php if ($row['cause'] == 'Meningitis') echo 'selected'; ?>>Meningitis</option>
                <option value="Appendicitis" <?php if ($row['cause'] == 'Appendicitis') echo 'selected'; ?>>Appendicitis</option>
                <option value="Constipation" <?php if ($row['cause'] == 'Constipation') echo 'selected'; ?>>Constipation</option>
                <option value="Food Poisoning" <?php if ($row['cause'] == 'Food Poisoning') echo 'selected'; ?>>Food Poisoning</option>
                <option value="Otitis Media" <?php if ($row['cause'] == 'Otitis Media') echo 'selected'; ?>>Otitis Media</option>
                <option value="Swimmer's Ear" <?php if ($row['cause'] == "Swimmer's Ear") echo 'selected'; ?>>Swimmer's Ear</option>
                <option value="Impacted Wax" <?php if ($row['cause'] == 'Impacted Wax') echo 'selected'; ?>>Impacted Wax</option>
                <option value="Dental Caries" <?php if ($row['cause'] == 'Dental Caries') echo 'selected'; ?>>Dental Caries</option>
                <option value="Pulpitis" <?php if ($row['cause'] == 'Pulpitis') echo 'selected'; ?>>Pulpitis</option>
                <option value="Gum Disease" <?php if ($row['cause'] == 'Gum Disease') echo 'selected'; ?>>Gum Disease</option>
                <option value="Rheumatoid Arthritis" <?php if ($row['cause'] == 'Rheumatoid Arthritis') echo 'selected'; ?>>Rheumatoid Arthritis</option>
                <option value="Lupus" <?php if ($row['cause'] == 'Lupus') echo 'selected'; ?>>Lupus</option>
                <option value="Gout" <?php if ($row['cause'] == 'Gout') echo 'selected'; ?>>Gout</option>
                <option value="Lactose Intolerance" <?php if ($row['cause'] == 'Lactose Intolerance') echo 'selected'; ?>>Lactose Intolerance</option>
                <option value="IBS" <?php if ($row['cause'] == 'IBS') echo 'selected'; ?>>IBS</option>
                <option value="Pyloric Stenosis" <?php if ($row['cause'] == 'Pyloric Stenosis') echo 'selected'; ?>>Pyloric Stenosis</option>
                <option value="Early Pregnancy" <?php if ($row['cause'] == 'Early Pregnancy') echo 'selected'; ?>>Early Pregnancy</option>
                <option value="Gastritis" <?php if ($row['cause'] == 'Gastritis') echo 'selected'; ?>>Gastritis</option>
                <option value="Motion Sickness" <?php if ($row['cause'] == 'Motion Sickness') echo 'selected'; ?>>Motion Sickness</option>
                <option value="Gastroesophageal Reflux" <?php if ($row['cause'] == 'Gastroesophageal Reflux') echo 'selected'; ?>>Gastroesophageal Reflux</option>
                <option value="Colic" <?php if ($row['cause'] == 'Colic') echo 'selected'; ?>>Colic</option>
                <option value="Refractive Errors" <?php if ($row['cause'] == 'Refractive Errors') echo 'selected'; ?>>Refractive Errors</option>
                <option value="Cataracts" <?php if ($row['cause'] == 'Cataracts') echo 'selected'; ?>>Cataracts</option>
                <option value="Glaucoma" <?php if ($row['cause'] == 'Glaucoma') echo 'selected'; ?>>Glaucoma</option>
                <option value="Diabetic Retinopathy" <?php if ($row['cause'] == 'Diabetic Retinopathy') echo 'selected'; ?>>Diabetic Retinopathy</option>
                <option value="Teething" <?php if ($row['cause'] == 'Teething') echo 'selected'; ?>>Teething</option>
                <option value="Hunger" <?php if ($row['cause'] == 'Hunger') echo 'selected'; ?>>Hunger</option>
                <option value="Oral Thrush" <?php if ($row['cause'] == 'Oral Thrush') echo 'selected'; ?>>Oral Thrush</option>
                <option value="Cleft Palate" <?php if ($row['cause'] == 'Cleft Palate') echo 'selected'; ?>>Cleft Palate</option>
                <option value="Congenital Heart Defect" <?php if ($row['cause'] == 'Congenital Heart Defect') echo 'selected'; ?>>Congenital Heart Defect</option>
                <option value="RSV" <?php if ($row['cause'] == 'RSV') echo 'selected'; ?>>RSV</option>
                <option value="Sepsis" <?php if ($row['cause'] == 'Sepsis') echo 'selected'; ?>>Sepsis</option>
                <option value="Contact Dermatitis" <?php if ($row['cause'] == 'Contact Dermatitis') echo 'selected'; ?>>Contact Dermatitis</option>
                <option value="Fungal Infection" <?php if ($row['cause'] == 'Fungal Infection') echo 'selected'; ?>>Fungal Infection</option>
                <option value="Allergic Reaction" <?php if ($row['cause'] == 'Allergic Reaction') echo 'selected'; ?>>Allergic Reaction</option>
                <option value="Measles" <?php if ($row['cause'] == 'Measles') echo 'selected'; ?>>Measles</option>
                <option value="Chickenpox" <?php if ($row['cause'] == 'Chickenpox') echo 'selected'; ?>>Chickenpox</option>
                <option value="Eczema" <?php if ($row['cause'] == 'Eczema') echo 'selected'; ?>>Eczema</option>
                <option value="Allergic Dermatitis" <?php if ($row['cause'] == 'Allergic Dermatitis') echo 'selected'; ?>>Allergic Dermatitis</option>
                <option value="Scabies" <?php if ($row['cause'] == 'Scabies') echo 'selected'; ?>>Scabies</option>
                <option value="Conjunctivitis" <?php if ($row['cause'] == 'Conjunctivitis') echo 'selected'; ?>>Conjunctivitis</option>
                <option value="Vertigo" <?php if ($row['cause'] == 'Vertigo') echo 'selected'; ?>>Vertigo</option>
                <option value="Low Blood Pressure" <?php if ($row['cause'] == 'Low Blood Pressure') echo 'selected'; ?>>Stomach Pain</option>
                <option value="Dehydration" <?php if ($row['cause'] == 'Dehydration') echo 'selected'; ?>>Dehydration</option>
                <option value="Essential Hypertension" <?php if ($row['cause'] == 'Essential Hypertension') echo 'selected'; ?>>Essential Hypertension</option>
                <option value="Stress" <?php if ($row['cause'] == 'Stress') echo 'selected'; ?>>Stress</option>
                <option value="Hyperthyroidism" <?php if ($row['cause'] == 'Hyperthyroidism') echo 'selected'; ?>>Hyperthyroidism</option>
            </select>

            <label for="symptoms">Symptoms</label>
            <select name="symptoms">
                <!-- Add your options here, truncated for brevity -->
                <option value="Fever" <?php if ($row['symptoms'] == 'Fever') echo 'selected'; ?>>Fever</option>
                <option value="Cough" <?php if ($row['symptoms'] == 'Cough') echo 'selected'; ?>>Cough</option>
                <option value="Cold" <?php if ($row['symptoms'] == 'Cold') echo 'selected'; ?>>Cold</option>
                <option value="Headache" <?php if ($row['symptoms'] == 'Headache') echo 'selected'; ?>>Headache</option>
                <option value="Sore Throat" <?php if ($row['symptoms'] == 'Sore Throat') echo 'selected'; ?>>Sore Throat</option>
                <option value="Stomach Pain" <?php if ($row['symptoms'] == 'Stomach Pain') echo 'selected'; ?>>Stomach Pain</option>
                <option value="Diarrhea" <?php if ($row['symptoms'] == 'Diarrhea') echo 'selected'; ?>>Diarrhea</option>
                <option value="Vomiting" <?php if ($row['symptoms'] == 'Vomiting') echo 'selected'; ?>>Vomiting</option>
                <option value="Skin Rash" <?php if ($row['symptoms'] == 'Skin Rash') echo 'selected'; ?>>Skin Rash</option>
                <option value="Ear Pain" <?php if ($row['symptoms'] == 'Ear Pain') echo 'selected'; ?>>Ear Pain</option>
                <option value="Eye Redness" <?php if ($row['symptoms'] == 'Eye Redness') echo 'selected'; ?>>Eye Redness</option>
                <option value="Body Pain" <?php if ($row['symptoms'] == 'Body Pain') echo 'selected'; ?>>Body Pain</option>
                <option value="Fatigue" <?php if ($row['symptoms'] == 'Fatigue') echo 'selected'; ?>>Fatigue</option>
                <option value="Difficulty Breathing" <?php if ($row['symptoms'] == 'Difficulty Breathing') echo 'selected'; ?>>Difficulty Breathing</option>
                <option value="Dizziness" <?php if ($row['symptoms'] == 'Dizziness') echo 'selected'; ?>>Dizziness</option>
                <option value="Nausea" <?php if ($row['symptoms'] == 'Nausea') echo 'selected'; ?>>Nausea</option>
                <option value="Chest Pain" <?php if ($row['symptoms'] == 'Chest Pain') echo 'selected'; ?>>Chest Pain</option>
                <option value="Toothache" <?php if ($row['symptoms'] == 'Toothache') echo 'selected'; ?>>Toothache</option>
                <option value="Itching" <?php if ($row['symptoms'] == 'Itching') echo 'selected'; ?>>Itching</option>
                <option value="Loss of Appetite" <?php if ($row['symptoms'] == 'Loss of Appetite') echo 'selected'; ?>>Loss of Appetite</option>
                <option value="Crying Excessively" <?php if ($row['symptoms'] == 'Crying Excessively') echo 'selected'; ?>>Crying Excessively</option>
                <option value="Poor Feeding" <?php if ($row['symptoms'] == 'Poor Feeding') echo 'selected'; ?>>Poor Feeding</option>
                <option value="High Temperature in Infant" <?php if ($row['symptoms'] == 'High Temperature in Infant') echo 'selected'; ?>>High Temperature in Infant</option>
                <option value="Vomiting After feeding" <?php if ($row['symptoms'] == 'Vomiting After feeding') echo 'selected'; ?>>Vomiting After feeding</option>
                <option value="Diaper Rash" <?php if ($row['symptoms'] == 'Diaper Rash') echo 'selected'; ?>>Diaper Rash</option>
                <option value="High Blood Pressure" <?php if ($row['symptoms'] == 'High Blood Pressure') echo 'selected'; ?>>High Blood Pressure</option>
                <option value="Joint Pain" <?php if ($row['symptoms'] == 'Joint Pain') echo 'selected'; ?>>Joint Pain</option>
                <option value="Swelling" <?php if ($row['symptoms'] == 'Swelling') echo 'selected'; ?>>Swelling</option>
                <option value="Blured Vision" <?php if ($row['symptoms'] == 'Blured Vision') echo 'selected'; ?>>Blured Vision</option>
            </select>

            <label for="duration">Duration</label>
            <select name="duration">
                <option value="1day" <?php if ($row['duration'] == '1day') echo 'selected'; ?>>1 day</option>
                <option value="2days" <?php if ($row['duration'] == '2days') echo 'selected'; ?>>2 days</option>
                <option value="3days" <?php if ($row['duration'] == '3days') echo 'selected'; ?>>3 days</option>
                <option value="4days" <?php if ($row['duration'] == '4days') echo 'selected'; ?>>4 days</option>
                <option value="5days" <?php if ($row['duration'] == '5days') echo 'selected'; ?>>5 days</option>
                <option value="6days" <?php if ($row['duration'] == '6days') echo 'selected'; ?>>6 days</option>
                <option value="7days" <?php if ($row['duration'] == '7days') echo 'selected'; ?>>7 days</option>
                <option value="8days" <?php if ($row['duration'] == '8days') echo 'selected'; ?>>8 days</option>
                <option value="9days" <?php if ($row['duration'] == '9days') echo 'selected'; ?>>9 days</option>
                <option value="10days" <?php if ($row['duration'] == '10days') echo 'selected'; ?>>10 days</option>
                <option value="11days" <?php if ($row['duration'] == '11days') echo 'selected'; ?>>11 days</option>
                <option value="12days" <?php if ($row['duration'] == '12days') echo 'selected'; ?>>12 days</option>
                <option value="13days" <?php if ($row['duration'] == '13days') echo 'selected'; ?>>13 days</option>
                <option value="14days" <?php if ($row['duration'] == '14days') echo 'selected'; ?>>14 days</option>
                <option value="15days" <?php if ($row['duration'] == '15days') echo 'selected'; ?>>15 days</option>
                <option value="16days" <?php if ($row['duration'] == '16days') echo 'selected'; ?>>16 days</option>
                <option value="17days" <?php if ($row['duration'] == '17 days') echo 'selected'; ?>>17 days</option>
                <option value="18days" <?php if ($row['duration'] == '18days') echo 'selected'; ?>>18 days</option>
                <option value="19days" <?php if ($row['duration'] == '19days') echo 'selected'; ?>>19 days</option>
                <option value="20days" <?php if ($row['duration'] == '20days') echo 'selected'; ?>>20 days</option>
                <option value="21days" <?php if ($row['duration'] == '21days') echo 'selected'; ?>>21 days</option>
                <option value="22days" <?php if ($row['duration'] == '22days') echo 'selected'; ?>>22 days</option>
                <option value="23days" <?php if ($row['duration'] == '23days') echo 'selected'; ?>>23 days</option>
                <option value="24days" <?php if ($row['duration'] == '24days') echo 'selected'; ?>>24 days</option>
                <option value="25days" <?php if ($row['duration'] == '25days') echo 'selected'; ?>>25 days</option>
                <option value="26days" <?php if ($row['duration'] == '26days') echo 'selected'; ?>>26 days</option>
                <option value="27days" <?php if ($row['duration'] == '27days') echo 'selected'; ?>>27 days</option>
                <option value="28days" <?php if ($row['duration'] == '28days') echo 'selected'; ?>>28 days</option>
                <option value="29days" <?php if ($row['duration'] == '29days') echo 'selected'; ?>>29 days</option>
                <option value="1month" <?php if ($row['duration'] == '1months') echo 'selected'; ?>>1 month</option>
                <option value="2months" <?php if ($row['duration'] == '2months') echo 'selected'; ?>>2 months</option>
                <option value="3months" <?php if ($row['duration'] == '3months') echo 'selected'; ?>>3 months</option>
                <option value="4months" <?php if ($row['duration'] == '4months') echo 'selected'; ?>>4 months</option>
                <option value="5months" <?php if ($row['duration'] == '5months') echo 'selected'; ?>>5 months</option>
                <option value="6months" <?php if ($row['duration'] == '6months') echo 'selected'; ?>>6 months</option>
                <option value="7months" <?php if ($row['duration'] == '7months') echo 'selected'; ?>>7 months</option>
                <option value="8months" <?php if ($row['duration'] == '8months') echo 'selected'; ?>>8 months</option>
                <option value="9months" <?php if ($row['duration'] == '9months') echo 'selected'; ?>>9 months</option>
                <option value="10months" <?php if ($row['duration'] == '10months') echo 'selected'; ?>>10 months</option>
                <option value="11months" <?php if ($row['duration'] == '11months') echo 'selected'; ?>>11 months</option>
                <option value="1year" <?php if ($row['duration'] == '1year') echo 'selected'; ?>>1 year</option>
                <option value="2year" <?php if ($row['duration'] == '2years') echo 'selected'; ?>>2 years</option>
                <option value="3year" <?php if ($row['duration'] == '3years') echo 'selected'; ?>>3 years</option>
                <option value="4year" <?php if ($row['duration'] == '4years') echo 'selected'; ?>>4 years</option>
                <option value="5year" <?php if ($row['duration'] == '5years') echo 'selected'; ?>>5 years</option>
                <option value="6year" <?php if ($row['duration'] == '6years') echo 'selected'; ?>>6 years</option>
                <option value="7year" <?php if ($row['duration'] == '7years') echo 'selected'; ?>>7 years</option>
                <option value="8year" <?php if ($row['duration'] == '8years') echo 'selected'; ?>>8 years</option>
                <option value="9year" <?php if ($row['duration'] == '9years') echo 'selected'; ?>>9 years</option>
                <option value="10year" <?php if ($row['duration'] == '10years') echo 'selected'; ?>>10 years</option>
            </select>

            <label for="severity">Severity</label>
            <select name="severity">
                <option value="Mild" <?php if ($row['severity'] == 'Mild') echo 'selected'; ?>>Mild</option>
                <option value="Moderate" <?php if ($row['severity'] == 'Moderate') echo 'selected'; ?>>Moderate</option>
                <option value="Severe" <?php if ($row['severity'] == 'Severe') echo 'selected'; ?>>Severe</option>
            </select>

            <button type="submit" name="update">Update</button>
        </form>
    </div>
</body>

</html>
<?php
mysqli_close($connect);
?>
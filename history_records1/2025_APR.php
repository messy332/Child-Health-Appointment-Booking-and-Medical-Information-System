                <?php
                include '../connection.php';
                include '../db_appointment.php';
                include '../db_patient_info.php';

                $sql = "SELECT appointments_details.ID,
            MONTHNAME(appointments_details.date),
            DAY(appointments_details.date),
            YEAR(appointments_details.date), 
            TIME_FORMAT(appointments_details.time,'%h:%i %p'),
            patient_information.F_name,
            patient_information.L_name,
            patient_information.Age,
            patient_information.Sex,
            patient_information.Date_Birth,
            patient_information.Address,
            patient_information.Contact_Number,
            patient_information.Email,
            complaints.cause,
            complaints.symptoms,
              prescriptions.medicine_name,
        prescriptions.dosage,
        prescriptions.frequency,
        prescriptions.duration,
        prescriptions.instructions
            FROM ((appointments_details
            INNER JOIN patient_information ON appointments_details.ID = patient_information.ID)
            INNER JOIN complaints ON appointments_details.ID = complaints.ID)
                    LEFT JOIN prescriptions ON complaints.ID = prescriptions.ID
            WHERE MONTH(appointments_details.date) = 4 
            AND YEAR(appointments_details.date) = 2025
            AND type='Telemedicine'
            AND status LIKE 'APPROVED%'
            ORDER BY appointments_details.date AND appointments_details.time AND appointments_details.ID;";

                $result = mysqli_query($connect, $sql);

                if (!$result) {
                    die("Connection Failed: " . mysqli_connect_error());
                }
                if ((mysqli_num_rows($result)) > 0) {
                ?>

                    <table border="1" style="border: none; border-collapse: collapse; margin: 20px 0px 60px 45px; width: 94%;">
                        <tr style="background: var(--color2);">
                            <th>#</th>
                            <th>Month</th>
                            <th>Day</th>
                            <th>Year</th>
                            <th>Time</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Primary Cause</th>
                            <th>Diagnosis</th>
                            <th>Medicine</th>
                            <th>Dosage</th>
                            <th>Frequency</th>
                            <th>Duration</th>
                            <th>Instructions</th>
                            <th>Age</th>
                            <th>Sex</th>
                            <th>Birth</th>
                            <th>Address</th>
                            <th>Contact #</th>
                            <th>Email</th>
                        </tr>

                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td><?php echo $row['ID']; ?></td>
                                <td><?php echo $row['MONTHNAME(appointments_details.date)']; ?></td>
                                <td><?php echo $row['DAY(appointments_details.date)']; ?></td>
                                <td><?php echo $row['YEAR(appointments_details.date)']; ?></td>
                                <td><?php echo $row["TIME_FORMAT(appointments_details.time,'%h:%i %p')"]; ?></td>
                                <td><?php echo $row['F_name']; ?></td>
                                <td><?php echo $row['L_name']; ?></td>
                                <td><?php echo $row['cause']; ?></td>
                                <td><?php echo $row['symptoms']; ?></td>
                                <td><?php echo $row['medicine_name']; ?></td>
                                <td><?php echo $row['dosage']; ?></td>
                                <td><?php echo $row['frequency']; ?></td>
                                <td><?php echo $row['duration']; ?></td>
                                <td><?php echo $row['instructions']; ?></td>
                                <td><?php echo $row['Age']; ?></td>
                                <td><?php echo $row['Sex']; ?></td>
                                <td><?php echo $row['Date_Birth']; ?></td>
                                <td><?php echo $row['Address']; ?></td>
                                <td><?php echo $row['Contact_Number']; ?></td>
                                <td><?php echo $row['Email']; ?></td>

                            </tr>
                        <?php
                        }
                        ?>
                    </table>
                <?php
                } else {
                    echo "<p style='margin: 200px 0px 400px 650px; font-size: 18px'> No Record Found </p>";
                }
                mysqli_close($connect);
                ?>
                </div>
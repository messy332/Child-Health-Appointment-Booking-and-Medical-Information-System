<?php
session_start();

include 'db_appointment.php';

$sql = "SELECT date, time, type FROM appointments_details ORDER BY date, time";
$result=mysqli_query($connect, $sql);

if(!$result){
    die("Query Failed: ".mysqli_error($connect));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE-Edge"/>
    <title>Appointment</title>
    <link rel="icon" type="image/png" href="image/LOGO.png">
    <!-- <link rel="stylesheet" href="../css/main.css"/>  -->
</head>
<body>
    <section>
        <table border='3' 
        style="margin: 50px 0px 0px 700px; position: absolute; width: 500px;">
        <p
        style="margin: 0px 0px 0px 700px; position: absolute; width: 500px;">
        <strong style="margin: 0px 0px 0px 170px;">
        Appointment Schedule</strong><br> Please Select
        Another Time and date that are not on the Data provided below. 
</p>
            <tr>
                <th>DATE</th>
                <th>TIME</th>
                <th colspan='2'>TYPE</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['date']); ?></td>
                    <td><?php echo htmlspecialchars($row['time']); ?></td>
                    <td><?php echo htmlspecialchars($row['type']); ?></td>
                </tr>
            <?php
             } 
            ?>
        </table>
    </section>

    <section>
    <h1>PEDIATRICS APPOINTMENT NOW!</h1>
        <form action="db_appointment.php" method="POST" >
            <label for="date">Date:</label>
            <input type="date" name="date" id="date" required>
            <br><br>

            <label for="time">Time:</label>
            <input type="time" name="time" id="time" required>
            <br><br>

            <br><br>

            <label>Type:</label>
            <select name="type" required>
                <option value="Physical Visit">Physical Visit</option>
                <option value="Telemedicine">Telemedicine</option>
            </select>
            <br><br>

            <label>Complaints:</label>
            <input type="text" name="complaints" required>  
            <br><br>

            <label>Symptoms:</label>
            <input type="text" name="symptoms" required>
            <br><br>
            
            <label>Email:</label>
            <input type="email" name="email" required>
            <br><br> 
            
            <input type="submit" name="continue" value="Book Appointment">
        </form>
    </section>
    <br><br>
    <a href="user_dashboard.php"><button>my account</button></a>
</body>
</html>
<?php
mysqli_close($connect);
?>
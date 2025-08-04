<?php
include 'connection.php';


$sql="SELECT patient_information.ID, patient_information.F_name, patient_information.L_name,
patient_information.Age, patient_information.Sex, patient_information.Date_Birth, patient_information.Address,
patient_information.Contact_Number, patient_information.Email, appointments_details.date, appointments_details.time,
appointments_details.type, appointments_details.complaints,appointments_details.symptoms, appointments_details.status
FROM patient_information
INNER JOIN appointments_details ON patient_information.ID=appointments_details.ID
WHERE appointments_details.type = 'Physical Visit'";

$result=mysqli_query($connect, $sql);

if(!$result){
    die("Connection Failed:".mysqli_connect_error());
}
if(mysqli_num_rows($result)>0){
?>
<table border="1">
    <tr>
        <th>#</th>
        <th>Firstname</th>
        <th>Lastname</th>
        <th>Age</th>
        <th>Sex</th>
        <th>Date of Birth</th>
        <th>Address</th>
        <th>Tel.#</th>
        <th>Email</th>
        <th>Date</th>
        <th>Time</th>
        <th>Type</th>
        <th>Complaints</th>
        <th>Symptoms</th>
        <th>Status</th>
        <th colspan="2">Action</th>
        <th colspan="3">STATUS</th>

    </tr>
    <?php
    while($row=mysqli_fetch_assoc($result)){
    ?>
    <tr>
        <td><?php echo $row ['ID'];?></td>
        <td><?php echo $row ['F_name'];?></td>
        <td><?php echo $row ['L_name'];?></td>
        <td><?php echo $row ['Age'];?></td>
        <td><?php echo $row ['Sex'];?></td>
        <td><?php echo $row ['Date_Birth'];?></td>
        <td><?php echo $row ['Address'];?></td>
        <td><?php echo $row ['Contact_Number'];?></td>
        <td><?php echo $row ['Email'];?></td>
        <td><?php echo $row ['date'];?></td>
        <td><?php echo $row ['time'];?></td>
        <td><?php echo $row ['type'];?></td>
        <td><?php echo $row ['complaints'];?></td>
        <td><?php echo $row ['symptoms'];?></td>
        <td><?php echo $row ['status'];?></td>
        <td><button><a href="#">Edit</a></button></td>
        <td><button><a href="#">Delete</a></button></td>
        <td><a href="approve.php?ID=<?php echo $row['ID']?>"><button>APPROVE</button></a></td>
        <td><a href="resched.php?id_sched=<?php echo $row['ID']?>"><button>RESCHEDULE</button></a></td>
        <td><a href="reject.php?id_reject=<?php echo $row['ID']?>"><button>REJECT</button></a></td>

    </tr>
    <?php
    }
    ?>
</table>
<?php
}else{
    echo "No data Found";
}
mysqli_close($connect);
?>

<?php
include 'connection.php';


$sql="SELECT patient_information.ID, patient_information.F_name, patient_information.L_name,
patient_information.Age, patient_information.Sex, patient_information.Date_Birth, patient_information.Address,
patient_information.Contact_Number, patient_information.Email, appointments_details.date, appointments_details.time,
appointments_details.type, appointments_details.complaints,appointments_details.symptoms, appointments_details.status
FROM patient_information
INNER JOIN appointments_details ON patient_information.ID=appointments_details.ID
WHERE appointments_details.type = 'Telemedicine'";

$result=mysqli_query($connect, $sql);

if(!$result){
    die("Connection Failed:".mysqli_connect_error());
}
if(mysqli_num_rows($result)>0){
?>
<table border="1" style="margin: 100px 0px 0px 0px">
    <tr>
        <th>#</th>
        <th>Firstname</th>
        <th>Lastname</th>
        <th>Age</th>
        <th>Sex</th>
        <th>Date of Birth</th>
        <th>Address</th>
        <th>Tel.#</th>
        <th>Email</th>
        <th>Date</th>
        <th>Time</th>
        <th>Type</th>
        <th>Complaints</th>
        <th>Symptoms</th>
        <th>Status</th>
        <th>Prescription</th>
        <th colspan="2">Action</th>
        <th colspan="3">STATUS</th>

    </tr>
    <?php
    while($row=mysqli_fetch_assoc($result)){
    ?>
    <tr>
        <td><?php echo $row ['ID'];?></td>
        <td><?php echo $row ['F_name'];?></td>
        <td><?php echo $row ['L_name'];?></td>
        <td><?php echo $row ['Age'];?></td>
        <td><?php echo $row ['Sex'];?></td>
        <td><?php echo $row ['Date_Birth'];?></td>
        <td><?php echo $row ['Address'];?></td>
        <td><?php echo $row ['Contact_Number'];?></td>
        <td><?php echo $row ['Email'];?></td>
        <td><?php echo $row ['date'];?></td>
        <td><?php echo $row ['time'];?></td>
        <td><?php echo $row ['type'];?></td>
        <td><?php echo $row ['complaints'];?></td>
        <td><?php echo $row ['symptoms'];?></td>
        <td><?php echo $row ['status'];?></td>
        <td><a href="prescription.php?pres_id=<?php echo $row['ID']?>"><button>ADD</button></a></td>
        <td><button><a href="#">Edit</a></button></td>
        <td><a href="delete.php?id_delete=<?php echo $row['id']?>"><button class="delete">DELETE</button></a></td>
        <td><a href="doc_approve.php?ID=<?php echo $row['ID']?>"><button>APPROVE</button></a></td>
        <td><a href="resched.php?id_sched=<?php echo $row['ID']?>"><button>RESCHEDULE</button></a></td>
        <td><a href="reject.php?id_reject=<?php echo $row['ID']?>"><button>REJECT</button></a></td>

    </tr>
    <?php
    }
    ?>
</table>
<?php
}else{
    echo "No data Found";
}

mysqli_close($connect);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>doctor_dashboard.com</title>
</head>
<body>
    
</body>
</html>

<?php
include 'connection.php';

// Initialize
$search = "";
$result = null;
$error = "";

// If search triggered
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($connect, $_GET['search']);
    $search_pattern = "%" . $search . "%";
    $id_pattern = is_numeric($search) ? $search : 0;
    $age_search = is_numeric($search) ? $search : 0;
    $sex_search = $search;

    $sql = "SELECT patient_information.ID, patient_information.F_name, patient_information.L_name,
    patient_information.Age, patient_information.Sex, patient_information.Date_Birth, patient_information.Address,
    patient_information.Contact_Number, patient_information.Email,appointments_details.date,
    appointments_details.time, appointments_details.type, appointments_details.complaints,
    appointments_details.symptoms, appointments_details.status, appointments_details.prescription
    FROM patient_information 
    INNER JOIN appointments_details ON patient_information.ID = appointments_details.ID
    WHERE patient_information.ID = '$id_pattern' 
    OR patient_information.F_name LIKE '$search_pattern' 
    OR patient_information.L_name LIKE '$search_pattern' 
    OR patient_information.Age = '$age_search' 
    OR patient_information.Sex = '$sex_search' 
    OR patient_information.Date_Birth LIKE '$search_pattern' 
    OR patient_information.Address LIKE '$search_pattern'
    OR patient_information.Contact_Number LIKE '$search_pattern'
    OR patient_information.Email LIKE '$search_pattern'
    OR appointments_details.date LIKE '$search_pattern'
    OR appointments_details.time LIKE '$search_pattern'
    OR appointments_details.type LIKE '$search_pattern'
    OR appointments_details.complaints LIKE '$search_pattern'
    OR appointments_details.symptoms LIKE '$search_pattern'
    OR appointments_details.status LIKE '$search_pattern'
    OR appointments_details.prescription LIKE '$search_pattern'";

    $result = mysqli_query($connect, $sql);

    if (!$result) {
        $error = "Error searching the database: " . mysqli_error($connect);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin.com</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .search-box { margin-top: 20px; }
        .search-box input { padding: 6px; width: 200px; }
        .search-box button { padding: 6px 12px; }
        .error { color: red; margin-top: 10px; }
        .no-results { margin-top: 20px; color: red; }
        .hide-btn { margin-top: 10px; }
    </style>
</head>
<body>

<h1>Patient Search</h1>

<div class="search-box">
    <form method="GET">
        <input type="text" name="search" placeholder="Search" value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>
</div>

<?php if (!empty($error)): ?>
    <div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<!-- Search Results -->
<?php if ($search): ?>
    <div id="search-results">
        <button class="hide-btn" onclick="hideResults()">Hide Results</button>

        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <h2>Search Results</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Age</th>
                    <th>Sex</th>
                    <th>Date of Birth</th>
                    <th>Address</th>
                    <th>Contact Number</th>
                    <th>Email</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Type</th>
                    <th>Complaints</th>
                    <th>Symptoms</th>
                    <th>Status</th>
                    <th>Prescription</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['ID']); ?></td>
                    <td><?php echo htmlspecialchars($row['F_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['L_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['Age']); ?></td>
                    <td><?php echo htmlspecialchars($row['Sex']); ?></td>
                    <td><?php echo htmlspecialchars($row['Date_Birth']); ?></td>
                    <td><?php echo htmlspecialchars($row['Address']); ?></td>
                    <td><?php echo htmlspecialchars($row['Contact_Number']); ?></td>
                    <td><?php echo htmlspecialchars($row['Email']); ?></td>
                    <td><?php echo htmlspecialchars($row['date']); ?></td>
                    <td><?php echo htmlspecialchars($row['time']); ?></td>
                    <td><?php echo htmlspecialchars($row['type']); ?></td>
                    <td><?php echo htmlspecialchars($row['complaints']); ?></td>
                    <td><?php echo htmlspecialchars($row['symptoms']); ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td><?php echo htmlspecialchars($row['prescription']); ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <div class="no-results">No patients found matching "<?php echo htmlspecialchars($search); ?>"</div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Default Tables -->
<div id="default-tables" style="<?php echo $search ? 'display: none;' : ''; ?>">

    <!-- Patient Information Table -->
    <?php
    include 'connection.php';
    $sql="SELECT * FROM `patient_information`";
    $result=mysqli_query($connect, $sql);

    if ($result && mysqli_num_rows($result) > 0):
    ?>
    <a href="registration_form.php"><button>ADD</button></a>
    <table>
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
            <th colspan="2">Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['ID']; ?></td>
            <td><?php echo $row['F_name']; ?></td>
            <td><?php echo $row['L_name']; ?></td>
            <td><?php echo $row['Age']; ?></td>
            <td><?php echo $row['Sex']; ?></td>
            <td><?php echo $row['Date_Birth']; ?></td>
            <td><?php echo $row['Address']; ?></td>
            <td><?php echo $row['Contact_Number']; ?></td>
            <td><?php echo $row['Email']; ?></td>
            <td><a href="edit.php?id=<?php echo $row['ID']; ?>"><button>EDIT</button></a></td>
            <td><a href="delete.php?id_delete=<?php echo $row['ID']; ?>"><button>DELETE</button></a></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: echo "No patient data found."; endif; mysqli_close($connect); ?>

    <!-- Appointments Table -->
    <?php
    include 'connection.php';
    $sql="SELECT * FROM `appointments_details`";
    $result=mysqli_query($connect, $sql);

    if ($result && mysqli_num_rows($result) > 0):
    ?>
    <table style="margin-top: 100px">
        <tr>
            <th>#</th>
            <th>Date</th>
            <th>Time</th>
            <th>Type</th>
            <th>Complaints</th>
            <th>Symptoms</th>
            <th>Status</th>
            <th>Prescription</th>
            <th colspan="2">Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['ID']; ?></td>
            <td><?php echo $row['date']; ?></td>
            <td><?php echo $row['time']; ?></td>
            <td><?php echo $row['type']; ?></td>
            <td><?php echo $row['complaints']; ?></td>
            <td><?php echo $row['symptoms']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['prescription']; ?></td>
            <td><a href="edit1.php?id=<?php echo $row['ID']; ?>"><button>EDIT</button></a></td>
            <td><a href="delete1.php?id_delete=<?php echo $row['ID']; ?>"><button>DELETE</button></a></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php else: echo "No appointment data found."; endif; mysqli_close($connect); ?>
</div>

<script>
    function hideResults() {
        document.getElementById('search-results').style.display = 'none';
        document.getElementById('default-tables').style.display = 'block';
    }
</script>

</body>
</html>

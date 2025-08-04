<?php
include 'connection.php';

// Initialize variables
$search = "";
$result = null;
$error = "";

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $search = trim($_POST['search']);

    if ($search === "") {
        // Empty search input - show all records
        $sql = "SELECT * FROM patient_information";
    } else {
        // Clean and build search query
        $search = mysqli_real_escape_string($connect, $search);
        $search_pattern = "%" . $search . "%";
        $id_pattern = is_numeric($search) ? $search : 0;
        $age_search = is_numeric($search) ? $search : 0;
        $sex_search = $search;

        $sql = "SELECT * FROM patient_information 
                WHERE ID = '$id_pattern' 
                OR F_name LIKE '$search_pattern' 
                OR L_name LIKE '$search_pattern' 
                OR Age = '$age_search' 
                OR Sex = '$sex_search' 
                OR Date_Birth LIKE '$search_pattern' 
                OR Address LIKE '$search_pattern'
                OR Contact_Number LIKE '$search_pattern'
                OR Email LIKE '$search_pattern'";
    }
} else {
    // Page loaded without search - show all records
    $sql = "SELECT * FROM patient_information";
}

// Execute query
$result = mysqli_query($connect, $sql);
if (!$result) {
    $error = "Error retrieving data: " . mysqli_error($connect);
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Patient Search</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .search-box {
            margin-bottom: 20px;
        }

        input[type="text"] {
            padding: 8px;
            width: 300px;
        }

        button {
            padding: 8px 12px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        table,
        th,
        td {
            border: 1px solid #ccc;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
        }

        .error {
            color: red;
        }

        .no-results {
            margin-top: 20px;
            color: #555;
        }
    </style>
</head>

<body>
    <h1>Patient Search</h1>

    <!-- Search Form -->
    <div class="search-box">
        <form method="POST">
            <input type="text"
                name="search"
                placeholder="Search"
                value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- Display any errors -->
    <?php if (!empty($error)): ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <!-- Display search results or full table -->
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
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
                </tr>
            <?php endwhile; ?>
        </table>
    <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <div class="no-results">
            No patients found matching "<?php echo htmlspecialchars($search); ?>"
        </div>
    <?php endif; ?>
</body>

</html>

<?php
// Close database connection
mysqli_close($connect);
?>
<?php
include 'connection.php';


if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM `reviews` WHERE ID = $id";
    $result = mysqli_query($connect, $sql);

    $row = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $rate = $_POST['rate'];
    $feedback = $_POST['feedback'];

    $sql = "UPDATE `reviews` SET `name`='$name',`age`='$age',`rate`='$rate',`feedback`='$feedback'  WHERE ID=$id";
    $result = mysqli_query($connect, $sql);

    if ($result) {
        header('location: admin.php#reviews');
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
    <title>Document</title>
</head>

<body>
    <form action="" method="POST">

        <label for="">Name: </label>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
        <br><br>

        <label>Age: </label><br>
        <select name="age" id="" required>
            <option value="" <?php if ($row['age'] == '') echo 'selected'; ?>></option>
            <option value="1 month" <?php if ($row['age'] == '1 month') echo 'selected'; ?>>1 month</option>
            <option value="2 months" <?php if ($row['age'] == '2 months') echo 'selected'; ?>>2 months</option>
            <option value="3 months" <?php if ($row['age'] == '3 months') echo 'selected'; ?>>3 months</option>
            <option value="4 months" <?php if ($row['age'] == '4 months') echo 'selected'; ?>>4 months</option>
            <option value="5 months" <?php if ($row['age'] == '5 months') echo 'selected'; ?>>5 months</option>
            <option value="6 months" <?php if ($row['age'] == '6 months') echo 'selected'; ?>>6 months</option>
            <option value="7 months" <?php if ($row['age'] == '7 months') echo 'selected'; ?>>7 months</option>
            <option value="8 months" <?php if ($row['age'] == '8 months') echo 'selected'; ?>>8 months</option>
            <option value="9 months" <?php if ($row['age'] == '9 months') echo 'selected'; ?>>9 months</option>
            <option value="10 months" <?php if ($row['age'] == '10 months') echo 'selected'; ?>>10 months</option>
            <option value="11 months" <?php if ($row['age'] == '11 months') echo 'selected'; ?>>11 months</option>
            <option value="1 year old" <?php if ($row['age'] == '1 year old') echo 'selected'; ?>>1 year old</option>
            <option value="2 years old" <?php if ($row['age'] == '2 years old') echo 'selected'; ?>>2 years old</option>
            <option value="3 years old" <?php if ($row['age'] == '3 years old') echo 'selected'; ?>>3 years old</option>
            <option value="4 years old" <?php if ($row['age'] == '4 years old') echo 'selected'; ?>>4 years old</option>
            <option value="5 years old" <?php if ($row['age'] == '5 years old') echo 'selected'; ?>>5 years old</option>
            <option value="6 years old" <?php if ($row['age'] == '6 years old') echo 'selected'; ?>>6 years old</option>
            <option value="7 years old" <?php if ($row['age'] == '7 years old') echo 'selected'; ?>>7 years old</option>
            <option value="8 years old" <?php if ($row['age'] == '8 years old') echo 'selected'; ?>>8 years old</option>
            <option value="9 years old" <?php if ($row['age'] == '9 years old') echo 'selected'; ?>>9 years old</option>
            <option value="10 years old" <?php if ($row['age'] == '10 years old') echo 'selected'; ?>>10 years old</option>
            <option value="11 years old" <?php if ($row['age'] == '11 years old') echo 'selected'; ?>>11 years old</option>
            <option value="12 years old" <?php if ($row['age'] == '12 years old') echo 'selected'; ?>>12 years old</option>
            <option value="13 years old" <?php if ($row['age'] == '13 years old') echo 'selected'; ?>>13 years old</option>
            <option value="14 years old" <?php if ($row['age'] == '14 years old') echo 'selected'; ?>>14 years old</option>
            <option value="15 years old" <?php if ($row['age'] == '15 years old') echo 'selected'; ?>>15 years old</option>
            <option value="16 years old" <?php if ($row['age'] == '16 years old') echo 'selected'; ?>>16 years old</option>
            <option value="17 years old" <?php if ($row['age'] == '17 years old') echo 'selected'; ?>>17 years old</option>
            <option value="18 years old" <?php if ($row['age'] == '18 years old') echo 'selected'; ?>>18 years old</option>
        </select>
        <br><br>

        <label for="">Rate: </label>
        <select name="rate" id="">
            <option value="" <?php if ($row['rate'] == '') echo 'selected'; ?>></option>
            <option value="⭐☆☆☆☆" <?php if ($row['rate'] == '⭐☆☆☆☆') echo 'selected'; ?>>⭐☆☆☆☆</option>
            <option value="⭐⭐☆☆☆" <?php if ($row['rate'] == '⭐⭐☆☆☆') echo 'selected'; ?>>⭐⭐☆☆☆</option>
            <option value="⭐⭐⭐☆☆" <?php if ($row['rate'] == '⭐⭐⭐☆☆') echo 'selected'; ?>>⭐⭐⭐☆☆</option>
            <option value="⭐⭐⭐⭐☆" <?php if ($row['rate'] == '⭐⭐⭐⭐☆') echo 'selected'; ?>>⭐⭐⭐⭐☆</option>
            <option value="⭐⭐⭐⭐⭐" <?php if ($row['rate'] == '⭐⭐⭐⭐⭐') echo 'selected'; ?>>⭐⭐⭐⭐⭐</option>
        </select>
        <br><br>

        <label for="">Feedback: </label>
        <textarea rows="5" name="feedback" required><?php echo $row['feedback']; ?></textarea>
        <br><br>

        <input type="submit" value="SUBMIT FEEDBACK" name="update">
        <br><br>

    </form>
</body>

</html>
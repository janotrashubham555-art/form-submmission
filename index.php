<?php
$insert = false;
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['name'])) {
    $server = "localhost";
    $username = "root";
    $password = "";
    $database = "trip";

    // Create connection
    $con = mysqli_connect($server, $username, $password, $database);

    // Check connection
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Collect post variables
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $desc = $_POST['desc'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO `trip` (`name`, `age`, `gender`, `email`, `phone`, `desc`, `dt`)
            VALUES ('$name', '$age', '$gender', '$email', '$phone', '$desc', current_timestamp())";

    if ($con->query($sql) === TRUE) {
        $insert = true;
    } else {
        echo "<p style='color:red;'>Error: " . $sql . "<br>" . $con->error . "</p>";
    }

    $con->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to IIT Gurdaspur Travel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <img class="bg" src="bg.jpg" alt="">
        <h1>Welcome to IIT Gurdaspur Trip Form</h1>
        <p>Enter your details to confirm your participation in the trip:</p>
        <?php
        if ($insert) {
            echo '<p class="submitmsg">Thanks for submitting the form, we are happy to see you joining us on this trip.</p>';
        }
        ?>
        <form action="index.php" method="post">
            <input type="text" name="name" id="name" placeholder="Enter your name" required>
            <input type="number" name="age" id="age" placeholder="Enter your age" required>
            <input type="text" name="gender" id="gender" placeholder="Enter your gender" required>
            <input type="email" name="email" id="email" placeholder="Enter your email" required>
            <input type="text" name="phone" id="phone" placeholder="Enter your phone" required>
            <textarea name="desc" id="desc" cols="30" rows="5" placeholder="Enter any other information here"></textarea>
            <button type="submit" class="btn">Submit</button>
            <button type="reset" class="btn">Reset</button>
        </form>
    </div>
    <script src="index.js"></script>
</body>
</html>

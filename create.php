<?php 
include 'db_connect.php'; 

if (isset($_POST['submit'])) {
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];
    $email = $_POST['email'];

    $sql = "INSERT INTO staff (firstname, lastname, email) VALUES ('$fname', '$lname', '$email')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: browse.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<html>
<body>
    <h2>Create Staff Record</h2>
    <form method="post" action="create.php">
        First Name: <input type="text" name="firstname" required><br><br>
        Last Name: <input type="text" name="lastname" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        <input type="submit" name="submit" value="Save Record">
    </form>
    <a href="index.php">Back</a>
</body>
</html>
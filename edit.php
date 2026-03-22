<?php
include 'db_connect.php';

$id = $_GET['id'];
$sql = "SELECT * FROM staff WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];
    $email = $_POST['email'];

    $updateSql = "UPDATE staff SET firstname='$fname', lastname='$lname', email='$email' WHERE id=$id";
    
    if ($conn->query($updateSql) === TRUE) {
        header("Location: browse.php");
    }
}
?>

<html>
<body>
    <h2>Edit Staff Record</h2>
    <form method="post">
        First Name: <input type="text" name="firstname" value="<?php echo $row['firstname']; ?>"><br><br>
        Last Name: <input type="text" name="lastname" value="<?php echo $row['lastname']; ?>"><br><br>
        Email: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>
        <input type="submit" name="update" value="Update Record">
    </form>
</body>
</html>
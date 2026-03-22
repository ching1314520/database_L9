<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM staff WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: browse.php");
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>
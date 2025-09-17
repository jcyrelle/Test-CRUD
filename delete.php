<?php
include 'db_connect.php';

if (isset($_GET['ID'])) {
    $id = $_GET['ID'];
    
    // SQL to delete a record
    $sql = "DELETE FROM users WHERE ID=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully.";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
// Redirect back to the main page
header("Location: index.php");
exit();
?>
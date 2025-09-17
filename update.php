<?php
include 'db_connect.php';

$id = "";
$name = "";
$email = "";

// Get user data for the form
if (isset($_GET['ID'])) {
    $id = $_GET['ID'];
    $sql = "SELECT Name, Email FROM users WHERE ID=$id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $name = $row['Name'];
        $email = $row['Email'];
    }
}

// Update user data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $id = $_POST['ID'];
    $name = $_POST['Name'];
    $email = $_POST['Email'];

    $sql = "UPDATE users SET Name='$name', Email='$email' WHERE ID=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php"); // Redirect after successful update
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="update-container">
    <h2>Update User</h2>
    <form method="post">
        <input type="hidden" name="ID" value="<?php echo $id; ?>">
        <div class="form-group">
            <label for="Name">Name:</label>
            <input type="text" id="Name" name="Name" required>
        </div>
        <div class="form-group">
            <label for="Email">Email:</label>   
            <input type="Email" id="Email" name="Email" required>
        </div>
        <button type="submit" name="update">Update User</button>
    </form>
</div>
</body>
</html>
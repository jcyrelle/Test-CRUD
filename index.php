<!DOCTYPE html>
<html>
<head>
    <title>SIMPLE CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>SIMPLE CRUD Application</h1>
        
<?php   
include 'db_connect.php';

// Create Operation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create'])) {
    $name = $_POST['Name']; 
    $email = $_POST['Email'];

    $sql = "INSERT INTO users (Name, Email) VALUES ('$name', '$email')";

    if ($conn->query($sql) === TRUE) {
        echo "<p>Record created successfully.</p>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Read Operation
$sql = "SELECT ID, Name, Email FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Current Users</h2>";
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["ID"] . "</td>";
        echo "<td>" . $row["Name"] . "</td>";
        echo "<td>" . $row["Email"] . "</td>";
        echo "<td><a href='update.php?ID=" . $row["ID"] . "'>Edit</a> | <a href='delete.php?ID=" . $row["ID"] . "'>Delete</a></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No users found.</p>";
}
?>

<hr>

<h2>Add New User</h2>
<form method="post" action="index.php">
    <form method="POST">
    <div class="form-group">
        <label for="Name">Name:</label>
        <input type="text" name="Name" id="Name" required>
    </div>

    <div class="form-group">
        <label for="Email">Email:</label>
        <input type="Email" name="Email" id="Email" required>
    </div>

    <button type="submit" name="create">Add User</button>
</form>

</body>
</html>
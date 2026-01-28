<?php
$servername = "your_server_name";
$username = "your_username";
$password = "your_password";
$dbname = "your_database_name";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['submit'])) {
        $f_name = $_POST['f_name'];
        $l_name = $_POST['l_name'];
        $student_id = $_POST['student_id'];
        $email = $_POST['email'];
        $subscription = $_POST['subscription'];
        $sql = "INSERT INTO students (f_name, l_name, student_id, email, subscription) VALUES ('$f_name', '$l_name', '$student_id', '$email', '$subscription')";

        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
}
$sql = "SELECT num, f_name, l_name, student_id, email, subscription FROM students";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>ID</th><th>First Name</th><th>Last Name</th><th>Student ID</th><th>Email</th><th>Subscription</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row["num"] . "</td><td>" . $row["f_name"] . "</td><td>" . $row["l_name"] . "</td><td>" . $row["student_id"] . "</td><td>" . $row["email"] . "</td><td>" . $row["subscription"] . "</td></tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}

$conn->close();
?>
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerer les etudiants</title>
    <style>
    </style>
</head>
<body>
    <div class="container">
        <h1>Gerer les etudiants</h1>
        <a href="index.html">Back to Home</a>
        <table>
        </table>
    </div>
</body>
</html>

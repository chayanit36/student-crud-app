<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "student_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE students 
            SET name='$name', email='$email', phone='$phone'
            WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: list.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h2>Edit Student</h2>

<form method="POST">
    Name: <br>
    <input type="text" name="name" value="<?= $row['name'] ?>"><br><br>

    Email: <br>
    <input type="email" name="email" value="<?= $row['email'] ?>"><br><br>

    Phone: <br>
    <input type="text" name="phone" value="<?= $row['phone'] ?>"><br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="list.php">Back</a>
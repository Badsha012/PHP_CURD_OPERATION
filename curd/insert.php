<?php
include('../dbconnect.php');
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dept = $_POST['department'];

    $sql = "INSERT INTO students (name, email, phone, department) VALUES ('$name', '$email', '$phone', '$dept')";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    }
}
?>

<h2>Add New Student</h2>
<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Phone: <input type="text" name="phone"><br><br>
    Dept: <input type="text" name="department"><br><br>
    <button type="submit" name="submit">Save Student</button>
</form>
<br><a href="index.php">Back to List</a>
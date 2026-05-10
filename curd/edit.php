<?php
include('../dbconnect.php');
$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($res);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $dept = $_POST['department'];

    $sql = "UPDATE students SET name='$name', email='$email', phone='$phone', department='$dept' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
    }
}
?>

<h2>Edit Student</h2>
<form method="POST">
    Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>
    Email: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>
    Phone: <input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br><br>
    Dept: <input type="text" name="department" value="<?php echo $row['department']; ?>"><br><br>
    <button type="submit" name="update">Update</button>
</form>
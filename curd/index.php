<?php
// dbconnect.php ফাইলটি এক ধাপ পেছনে আছে তাই ../ ব্যবহার করা হয়েছে
include '../dbconnect.php';
$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>

<h2>Student List</h2>
<a href="insert.php" style="padding: 5px 10px; background: #28a745; color: white; text-decoration: none; border-radius: 3px;">Add New Student</a>
<br><br>

<table border="1" cellpadding="10" style="border-collapse: collapse; width: 100%;">
    <tr style="background-color: #f2f2f2;">
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Department</th>
        <th>Action</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo $row['department']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $row['id']; ?>" style="color: blue;">Edit</a> | 
            <a href="delete.php?id=<?php echo $row['id']; ?>" style="color: red;" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>
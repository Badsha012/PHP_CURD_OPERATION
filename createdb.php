<?php
include 'config.php';
$sql = "CREATE DATABASE IF NOT EXISTS student_db";
if(mysqli_query($conn, $sql)){
    echo "Database created successfully";
} else {
    echo "Error creating database: " . mysqli_error($conn);
}
?>
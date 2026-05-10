<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "student_db";

//Only server er sathe connect hobe
$conn = mysqli_connect($servername, $username, $password);
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>
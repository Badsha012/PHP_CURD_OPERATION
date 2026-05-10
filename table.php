<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "student_db";

// ১. ডাটাবেস সার্ভারের সাথে কানেক্ট করা
$conn = mysqli_connect($servername, $username, $password);
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

// ২. ডাটাবেস তৈরি করা (যদি না থাকে) - এটি আপনার কোডে মিসিং ছিল
$sql_db = "CREATE DATABASE IF NOT EXISTS $dbname";
if (!mysqli_query($conn, $sql_db)) {
    die("Error creating database: " . mysqli_error($conn));
}

// ৩. এখন ডাটাবেসটি সিলেক্ট করা
mysqli_select_db($conn, $dbname);

// ৪. টেবিল তৈরি করা
$sql = "CREATE TABLE IF NOT EXISTS students(
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    department VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if(mysqli_query($conn, $sql)){
    echo "Database and Table 'students' ready successfully!";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
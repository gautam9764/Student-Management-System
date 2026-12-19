<?php
    $host = "localhost";
    $username = "root";
    $password = "";
    $database ="student_management_system";

    $conn = mysqli_connect($host , $username , $password , $database);
   
    if (!$conn) {
        error_log("Database connection failed: " . mysqli_connect_error());
    }
?>
<?php
    $host = "localhost";
    $username = "root";
    $password = "";
    $database ="student_management_system";

    $conn = mysqli_connect($host, $username, $password, $database);
    if (!$conn) {
        error_log("Database connection failed: " . mysqli_connect_error());
        http_response_code(500);
        exit("Unable to connect to the database.");
    }
    if (!mysqli_set_charset($conn, "utf8mb4")) {
        error_log("Unable to set database character set: " . mysqli_error($conn));
        http_response_code(500);
        exit("Unable to initialize the database connection.");
    }
?>
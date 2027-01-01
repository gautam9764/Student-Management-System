
<?php

require_once __DIR__ . "/../../../config/db.php";


$err = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get Form Data
    $subject = trim($_POST["subject"] ?? "");
    $task = trim($_POST["task"] ?? "");
    $end_time = trim($_POST["end_time"] ?? "");

    // Subject Validation
    if (empty($subject)) {
        $err[] = "Subject is required!";
    }

    // Task Validation
    if (empty($task)) {
        $err[] = "Task is required!";
    }

    // End Time Validation
    if (empty($end_time)) {
        $err[] = "End Time is required!";
    }

    // Date Validation
    if (!empty($end_time)) {
        $date = DateTime::createFromFormat('Y-m-d', $end_time);

        if (!$date || $date->format('Y-m-d') !== $end_time) {
            $err[] = "Invalid End Date!";
        }
    }

    // Insert Data
    if (empty($err)) {

        $sql = "INSERT INTO notice (subject, task, end_time)
                VALUES ('$subject' , '$task' , '$end_time')";

        $data = mysqli_connect($conn , $sql);

        if ($data) {
            header("Location: index.php");
            exit;
        } else {
            $err[] = "Notice Insert Failed!";
        }

    }

    // Display Errors
    if (!empty($err)) {

        foreach ($err as $errs) {
            echo htmlspecialchars($errs) . "<br>";
        }

    }
}

?>

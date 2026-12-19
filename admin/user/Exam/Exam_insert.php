
<?php
require_once __DIR__ . "/../../../config/db.php";

$err = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get Form Data
    $subject = trim($_POST["subject"] ?? "");
    $exam_date = trim($_POST["exam_date"] ?? "");
    $exam_time = trim($_POST["exam_time"] ?? "");

    // Subject Validation
    if (empty($subject)) {
        $err[] = "Subject is required!";
    }

    // Exam Date Validation
    if (empty($exam_date)) {
        $err[] = "Exam Date is required!";
    } else {
        $date = DateTime::createFromFormat('Y-m-d', $exam_date);

        if (!$date || $date->format('Y-m-d') !== $exam_date) {
            $err[] = "Invalid Exam Date!";
        }
    }

    // Exam Time Validation
    if (empty($exam_time)) {
        $err[] = "Exam Time is required!";
    } else {
        $time = DateTime::createFromFormat('H:i', $exam_time);

        if (!$time || $time->format('H:i') !== $exam_time) {
            $err[] = "Invalid Exam Time!";
        }
    }

    // Insert Data
    if (empty($err)) {

        $sql = "INSERT INTO exam (subject, exam_date, exam_time)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $subject,
                $exam_date,
                $exam_time
            );

            $data = mysqli_stmt_execute($stmt);

            if ($data) {
                mysqli_stmt_close($stmt);
                header("Location: index.php");
                exit;
            } else {
                $err[] = "Exam Insert Failed!";
            }

            mysqli_stmt_close($stmt);

        } else {
            $err[] = "Database Query Error!";
        }
    }

    // Display Errors
    if (!empty($err)) {
        foreach ($err as $errs) {
            echo htmlspecialchars($errs) . "<br>";
        }
        echo '<br><a href="index.php">Go Back</a>';
    }
} else {
    header("Location: index.php");
    exit;
}

?>

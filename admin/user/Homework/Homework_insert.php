
<?php

require_once __DIR__ . "/../../../config/db.php";


// Check POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Get form data
$subject = trim($_POST['subject'] ?? '');
$end_day = trim($_POST['end_day'] ?? '');
$subject_homework = trim($_POST['subject_homework'] ?? '');


// Validate empty fields
if (
    empty($subject) ||
    empty($end_day) ||
    empty($subject_homework)
) {
    echo "<script>
        alert('Please fill all fields!');
        window.location.href = 'index.php';
    </script>";
    exit;
}


// Validate date
$date = DateTime::createFromFormat('Y-m-d', $end_day);

if (!$date || $date->format('Y-m-d') !== $end_day) {
    echo "<script>
        alert('Invalid End-Day!');
        window.location.href = 'index.php';
    </script>";
    exit;
}


// Insert query
$sql = "INSERT INTO homework
        (subject, end_day, subject_homework)
        VALUES (?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query Error: " . mysqli_error($conn));
}


// Bind parameters
mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $subject,
    $end_day,
    $subject_homework
);


// Execute query
if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    echo "<script>
        alert('Homework Added Successfully!');
        window.location.href = 'index.php';
    </script>";
    exit;

} else {

    echo "Insert Failed: " . htmlspecialchars(mysqli_stmt_error($stmt));

}

mysqli_stmt_close($stmt);

?>

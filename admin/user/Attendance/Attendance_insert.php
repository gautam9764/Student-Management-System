
<?php

require_once __DIR__ . "/../../../config/db.php";

// Check POST Request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ./index.php");
    exit;
}

// Get Form Data
$attendance_date = $_POST['attendance_date'] ?? '';
$attendance = $_POST['attendance'] ?? [];

// Validate Date
$date = DateTime::createFromFormat('Y-m-d', $attendance_date);

if (!$date || $date->format('Y-m-d') !== $attendance_date) {
    die("Invalid Attendance Date!");
}

// Check Attendance
if (!is_array($attendance) || empty($attendance)) {
    die("No Attendance Data Found!");
}

// Fetch All Student IDs
$sql = "SELECT id FROM students";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Student Fetch Error: " . mysqli_error($conn));
}

$student_ids = [];

while ($row = mysqli_fetch_assoc($result)) {
    $student_ids[] = (int) $row['id'];
}

// Validate Attendance Count
if (count($attendance) !== count($student_ids)) {
    die("Please mark attendance for all students!");
}

// Validate Every Student
foreach ($student_ids as $student_id) {

    if (
        !isset($attendance[$student_id]) ||
        !in_array($attendance[$student_id], ['Present', 'Absent'], true)
    ) {
        die("Invalid attendance for student ID: " . $student_id);
    }

}

// Start Transaction
mysqli_begin_transaction($conn);

try {

    // Check Existing Attendance
    $check_sql = "SELECT id FROM attendance
                  WHERE student_id = ?
                  AND attendance_date = ?";

    $check_stmt = mysqli_prepare($conn, $check_sql);

    // Insert Query
    $insert_sql = "INSERT INTO attendance
                   (student_id, attendance_date, status)
                   VALUES (?, ?, ?)";

    $insert_stmt = mysqli_prepare($conn, $insert_sql);

    // Update Query
    $update_sql = "UPDATE attendance
                   SET status = ?
                   WHERE student_id = ?
                   AND attendance_date = ?";

    $update_stmt = mysqli_prepare($conn, $update_sql);

    foreach ($student_ids as $student_id) {

        $status = $attendance[$student_id];

        // Check Existing Record
        mysqli_stmt_bind_param(
            $check_stmt,
            "is",
            $student_id,
            $attendance_date
        );

        mysqli_stmt_execute($check_stmt);

        mysqli_stmt_bind_result($check_stmt, $existing_id);

        $exists = mysqli_stmt_fetch($check_stmt);

        mysqli_stmt_free_result($check_stmt);

        if ($exists) {

            // Update Existing Attendance
            mysqli_stmt_bind_param(
                $update_stmt,
                "sis",
                $status,
                $student_id,
                $attendance_date
            );

            mysqli_stmt_execute($update_stmt);

        } else {

            // Insert New Attendance
            mysqli_stmt_bind_param(
                $insert_stmt,
                "iss",
                $student_id,
                $attendance_date,
                $status
            );

            mysqli_stmt_execute($insert_stmt);

        }

    }

    // Commit Transaction
    mysqli_commit($conn);

    mysqli_stmt_close($check_stmt);
    mysqli_stmt_close($insert_stmt);
    mysqli_stmt_close($update_stmt);

    // Success Message
    echo "
    <!DOCTYPE html>
    <html lang='en'>

    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <script src='https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4'></script>
        <title>Attendance Saved</title>
    </head>

    <body class='min-h-screen bg-slate-100 flex items-center justify-center p-4'>

        <div class='bg-white p-8 rounded-2xl shadow-lg text-center max-w-md w-full'>

            <h1 class='text-2xl font-bold text-green-600 mb-3'>
                Attendance Saved Successfully!
            </h1>

            <p class='text-slate-600 mb-6'>
                All students attendance has been saved successfully.
            </p>

            <a href='./index.php'
                class='inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold'>
                Back to Attendance
            </a>

        </div>

    </body>
    </html>
    ";

} catch (Exception $e) {

    mysqli_rollback($conn);

    if (isset($check_stmt)) mysqli_stmt_close($check_stmt);
    if (isset($insert_stmt)) mysqli_stmt_close($insert_stmt);
    if (isset($update_stmt)) mysqli_stmt_close($update_stmt);

    die("Attendance Error: " . htmlspecialchars($e->getMessage()));

}

?>


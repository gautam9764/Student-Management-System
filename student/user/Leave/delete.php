
<?php

require_once __DIR__ . "/../../../config/db.php";


$id = (int)($_GET['id'] ?? 0);
$student_id = (int)($_GET['student_id'] ?? 0);

if ($id <= 0 || $student_id <= 0) {
    exit("Invalid request.");
}

// Delete only the student's own pending leave
$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM leaves
     WHERE id = ? AND student_id = ? AND status = 'Pending'"
);

mysqli_stmt_bind_param($stmt, "ii", $id, $student_id);

if (mysqli_stmt_execute($stmt)) {

    $deleted = mysqli_stmt_affected_rows($stmt);

    mysqli_stmt_close($stmt);

    if ($deleted > 0) {
        header("Location: index.php?student_id=$student_id&deleted=1");
        exit;
    }

    exit("Leave not found or cannot be deleted.");
}

mysqli_stmt_close($stmt);

exit("Unable to delete leave.");

?>

<?php
require_once __DIR__ . "/../../../config/db.php";
require_once __DIR__ . "/../../includes/module_helpers.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("Method not allowed.");
}
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit("Invalid homework ID.");
}
$stmt = mysqli_prepare($conn, "DELETE FROM homework WHERE id = ?");
if (!$stmt) {
    error_log("Unable to prepare homework deletion: " . mysqli_error($conn));
    http_response_code(500);
    exit("Unable to delete homework right now.");
}
mysqli_stmt_bind_param($stmt, "i", $id);
if (!mysqli_stmt_execute($stmt)) {
    error_log("Unable to delete homework: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    http_response_code(500);
    exit("Unable to delete homework right now.");
}
mysqli_stmt_close($stmt);
header("Location: Homework.php?status=deleted");
exit;

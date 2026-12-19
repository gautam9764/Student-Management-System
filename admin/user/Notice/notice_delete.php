<?php
require_once __DIR__ . "/../../../config/db.php";
require_once __DIR__ . "/notice_files.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    header("Allow: POST");
    exit("Method not allowed.");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit("Invalid notice ID.");
}

$stmt = mysqli_prepare($conn, "SELECT pdf_file FROM notice WHERE id = ?");
if (!$stmt) {
    error_log("Unable to prepare notice lookup: " . mysqli_error($conn));
    http_response_code(500);
    exit("Unable to load the notice. Please try again.");
}
mysqli_stmt_bind_param($stmt, "i", $id);
if (!mysqli_stmt_execute($stmt)) {
    error_log("Unable to load notice: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    http_response_code(500);
    exit("Unable to load the notice. Please try again.");
}
$result = mysqli_stmt_get_result($stmt);
if (!$result) {
    error_log("Unable to read notice result: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    http_response_code(500);
    exit("Unable to load the notice. Please try again.");
}
$notice = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$notice) {
    http_response_code(404);
    exit("Notice not found.");
}

$stmt = mysqli_prepare($conn, "DELETE FROM notice WHERE id = ?");
if (!$stmt) {
    error_log("Unable to prepare notice deletion: " . mysqli_error($conn));
    http_response_code(500);
    exit("Unable to delete the notice. Please try again.");
}
mysqli_stmt_bind_param($stmt, "i", $id);

if (!mysqli_stmt_execute($stmt)) {
    error_log("Unable to delete notice: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    http_response_code(500);
    exit("Unable to delete the notice. Please try again.");
}

mysqli_stmt_close($stmt);
removeNoticePdf($notice["pdf_file"]);
header("Location: Notice.php");
exit;

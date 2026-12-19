
<?php

require_once __DIR__ . "/../../../config/db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Method Not Allowed");
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    exit("Invalid Leave ID.");
}

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM leaves WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    $deleted = mysqli_stmt_affected_rows($stmt);

    mysqli_stmt_close($stmt);

    if ($deleted > 0) {
        header("Location: index.php?deleted=1");
        exit;
    }

    exit("Leave application not found.");
}

mysqli_stmt_close($stmt);

exit("Unable to delete leave application.");

?>

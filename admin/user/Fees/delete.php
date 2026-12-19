<?php

require_once __DIR__ . "/../../../config/db.php";

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("DELETE FROM fees WHERE id=?");
$stmt->bind_param("i", $id);

if ($id > 0) {
    $stmt->execute();
}

header("Location: index.php");
exit;

?>
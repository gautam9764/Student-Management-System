<?php

require_once __DIR__ . "/../../../config/db.php";

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM fees WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$fee = $stmt->get_result()->fetch_assoc();

if (!$fee) {
    die("Fee record not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $total = (float)$_POST['total_fees'];
    $paid = (float)$fee['paid_amount'];
    $due = $_POST['due_date'];

    if ($total <= 0 || $total < $paid) {
        die("Total fees cannot be less than paid fees.");
    }

    $pending = $total - $paid;

    $status = $pending == 0
        ? "Paid"
        : ($paid > 0 ? "Partial" : "Pending");

    $update = $conn->prepare(
        "UPDATE fees SET total_fees=?,
        pending_amount=?, status=?, due_date=?
        WHERE id=?"
    );

    $update->bind_param(
        "ddssi",
        $total, $pending, $status, $due, $id
    );

    $update->execute();

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow">

<h1 class="text-2xl font-bold mb-6">Edit Fees</h1>

<form method="POST" class="space-y-4">

<label class="block">Total Fees</label>
<input type="number" name="total_fees"
value="<?= $fee['total_fees'] ?>"
step="0.01" min="0.01" required
class="w-full border p-3 rounded">

<label class="block">Already Paid</label>
<input type="text" readonly
value="<?= $fee['paid_amount'] ?>"
class="w-full border p-3 rounded bg-gray-100">

<label class="block">Due Date</label>
<input type="date" name="due_date"
value="<?= $fee['due_date'] ?>"
class="w-full border p-3 rounded">

<button class="bg-blue-600 text-white p-3 rounded w-full">
Update Fees
</button>

</form>
</div>
</body>
</html>

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM fees WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$fee = $stmt->get_result()->fetch_assoc();

if (!$fee) {
    die("Fee record not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $total = (float)$_POST['total_fees'];
    $paid = (float)$fee['paid_amount'];
    $due = $_POST['due_date'];

    if ($total <= 0 || $total < $paid) {
        die("Total fees cannot be less than paid fees.");
    }

    $pending = $total - $paid;

    $status = $pending == 0
        ? "Paid"
        : ($paid > 0 ? "Partial" : "Pending");

    $update = $conn->prepare(
        "UPDATE fees SET total_fees=?,
        pending_amount=?, status=?, due_date=?
        WHERE id=?"
    );

    $update->bind_param(
        "ddssi",
        $total, $pending, $status, $due, $id
    );

    $update->execute();

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow">

<h1 class="text-2xl font-bold mb-6">Edit Fees</h1>

<form method="POST" class="space-y-4">

<label class="block">Total Fees</label>
<input type="number" name="total_fees"
value="<?= $fee['total_fees'] ?>"
step="0.01" min="0.01" required
class="w-full border p-3 rounded">

<label class="block">Already Paid</label>
<input type="text" readonly
value="<?= $fee['paid_amount'] ?>"
class="w-full border p-3 rounded bg-gray-100">

<label class="block">Due Date</label>
<input type="date" name="due_date"
value="<?= $fee['due_date'] ?>"
class="w-full border p-3 rounded">

<button class="bg-blue-600 text-white p-3 rounded w-full">
Update Fees
</button>

</form>
</div>
</body>
</html>
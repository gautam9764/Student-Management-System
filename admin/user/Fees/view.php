<?php

require_once __DIR__ . "/../../../config/db.php";

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT fees.*, students.name,
    students.id AS student_id, students.email,
    students.course
    FROM fees
    JOIN students ON fees.student_id=students.id
    WHERE fees.id=?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$fee = $stmt->get_result()->fetch_assoc();

if (!$fee) {
    die("Record not found.");
}

$payments = $conn->prepare(
    "SELECT * FROM fee_payments
    WHERE fee_id=? ORDER BY id DESC"
);

$payments->bind_param("i", $id);
$payments->execute();

$history = $payments->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
<title>Fee Details</title>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow">

<h1 class="text-2xl font-bold mb-6">Fee Details</h1>

<div class="grid md:grid-cols-2 gap-4">

<p><b>Student:</b>
<?= htmlspecialchars($fee['name']) ?></p>

<p><b>Student ID:</b>
<?= htmlspecialchars($fee['student_id']) ?></p>

<p><b>Email:</b>
<?= htmlspecialchars($fee['email']) ?></p>

<p><b>Course:</b>
<?= htmlspecialchars($fee['course']) ?></p>

<p><b>Total Fees:</b>
₹<?= number_format($fee['total_fees'],2) ?></p>

<p><b>Paid Fees:</b>
₹<?= number_format($fee['paid_amount'],2) ?></p>

<p><b>Pending Fees:</b>
₹<?= number_format($fee['pending_amount'],2) ?></p>

<p><b>Status:</b>
<?= htmlspecialchars($fee['status']) ?></p>

</div>

<hr class="my-6">

<h2 class="text-xl font-bold mb-4">Payment History</h2>

<div class="overflow-x-auto">
<table class="w-full text-left">

<tr class="bg-gray-200">
<th class="p-3">Payment ID</th>
<th class="p-3">Amount</th>
<th class="p-3">Method</th>
<th class="p-3">Date</th>
</tr>

<?php while($p = $history->fetch_assoc()): ?>

<tr class="border-b">
<td class="p-3"><?= $p['id'] ?></td>
<td class="p-3">₹<?= number_format($p['amount'],2) ?></td>
<td class="p-3"><?= htmlspecialchars($p['payment_method']) ?></td>
<td class="p-3"><?= $p['payment_date'] ?></td>
</tr>

<?php endwhile; ?>

</table>
</div>

<a href="index.php"
class="inline-block mt-6 text-blue-600">
Back to Fees
</a>

</div>
</body>
</html>
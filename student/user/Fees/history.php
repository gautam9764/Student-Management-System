<?php

require_once __DIR__ . "/../../../config/db.php";

$student_id = (int)($_GET['student_id'] ?? 0);
$fee_id = (int)($_GET['fee_id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT * FROM fee_payments
    WHERE fee_id=? AND student_id=?
    ORDER BY id DESC"
);

$stmt->bind_param("ii", $fee_id, $student_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
<title>Payment History</title>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow">

<h1 class="text-2xl font-bold mb-6">
My Payment History
</h1>

<table class="w-full text-left">

<thead class="bg-gray-200">
<tr>
<th class="p-3">ID</th>
<th class="p-3">Amount</th>
<th class="p-3">Method</th>
<th class="p-3">Transaction ID</th>
<th class="p-3">Date</th>
<th class="p-3">Receipt</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()): ?>

<tr class="border-b">

<td class="p-3"><?= $row['id'] ?></td>

<td class="p-3">
₹<?= number_format($row['amount'],2) ?>
</td>

<td class="p-3">
<?= htmlspecialchars($row['payment_method']) ?>
</td>

<td class="p-3">
<?= htmlspecialchars($row['transaction_id'] ?? '-') ?>
</td>

<td class="p-3">
<?= $row['payment_date'] ?>
</td>

<td class="p-3">
<a href="receipt.php?id=<?= (int)$row['id'] ?>" class="text-blue-600">View</a>
</td>

</tr>

<?php endwhile; ?>

</tbody>
</table>

<a href="index.php" class="inline-block mt-5 text-blue-600">
Back
</a>

</div>
</body>
</html>
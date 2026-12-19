
<?php

require_once __DIR__ . "/../../../config/db.php";

$payment_id = (int)($_GET['id'] ?? 0);

if ($payment_id <= 0) {
    die("Invalid Receipt ID.");
}

// Get Student Payment Receipt
$stmt = $conn->prepare(
    "SELECT p.*, 
            s.name, 
            s.id AS student_id, 
            s.course
     FROM fee_payments p
     JOIN students s ON p.student_id = s.id
     WHERE p.id = ?"
);

$stmt->bind_param("i", $payment_id);

$stmt->execute();

$receipt = $stmt->get_result()->fetch_assoc();

$stmt->close();

if (!$receipt) {
    die("Receipt not found or Unauthorized Access.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>

<title>Payment Receipt</title>

</head>

<body class="bg-gray-100 p-6">

<div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow">

<h1 class="text-2xl font-bold text-center">
STUDENT PAYMENT RECEIPT
</h1>

<p class="text-center text-gray-500 mb-8">
Student Management System
</p>

<hr>

<div class="space-y-4 mt-6">

<p><b>Receipt No:</b>
<?= (int)$receipt['id'] ?></p>

<p><b>Student Name:</b>
<?= htmlspecialchars($receipt['name']) ?></p>

<p><b>Student ID:</b>
<?= (int)$receipt['student_id'] ?></p>

<p><b>Course:</b>
<?= htmlspecialchars($receipt['course'] ?? '-') ?></p>

<p><b>Payment Amount:</b>
₹<?= number_format($receipt['amount'],2) ?></p>

<p><b>Payment Method:</b>
<?= htmlspecialchars($receipt['payment_method']) ?></p>

<p><b>Transaction ID:</b>
<?= htmlspecialchars($receipt['transaction_id'] ?? '-') ?></p>

<p><b>Payment Date:</b>
<?= htmlspecialchars($receipt['payment_date']) ?></p>

</div>

<hr class="my-6">

<h2 class="text-center text-green-600 font-bold text-xl">
Payment Successful
</h2>

<button onclick="window.print()"
class="w-full bg-blue-600 text-white p-3 rounded-lg mt-6">

Print Receipt

</button>

</div>

</body>
</html>

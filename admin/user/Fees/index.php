<?php

require_once __DIR__ . "/../../../config/db.php";


$total = $conn->query(
    "SELECT SUM(total_fees) AS amount FROM fees"
)->fetch_assoc()['amount'] ?? 0;

$paid = $conn->query(
    "SELECT SUM(paid_amount) AS amount FROM fees"
)->fetch_assoc()['amount'] ?? 0;

$pending = $conn->query(
    "SELECT SUM(pending_amount) AS amount FROM fees"
)->fetch_assoc()['amount'] ?? 0;

$sql = "SELECT fees.*, students.name,
        students.id AS student_id
        FROM fees
        JOIN students ON fees.student_id = students.id
        ORDER BY fees.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>

<title>Admin Fees Management</title>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-7xl mx-auto">

<h1 class="text-3xl font-bold mb-6">
Fees Management
</h1>

<div class="grid md:grid-cols-3 gap-5 mb-8">

<div class="bg-white p-6 rounded-xl shadow">
<h2 class="text-gray-500">Total Fees</h2>
<p class="text-2xl font-bold text-blue-600">
₹<?= number_format($total, 2) ?>
</p>
</div>

<div class="bg-white p-6 rounded-xl shadow">
<h2 class="text-gray-500">Paid Fees</h2>
<p class="text-2xl font-bold text-green-600">
₹<?= number_format($paid, 2) ?>
</p>
</div>

<div class="bg-white p-6 rounded-xl shadow">
<h2 class="text-gray-500">Pending Fees</h2>
<p class="text-2xl font-bold text-red-600">
₹<?= number_format($pending, 2) ?>
</p>
</div>

</div>

<div class="flex justify-between mb-5">

<h2 class="text-xl font-bold">All Student Fees</h2>

<a href="add.php"
class="bg-blue-600 text-white px-5 py-2 rounded-lg">
+ Add Fees
</a>

</div>

<div class="bg-white rounded-xl shadow overflow-x-auto">

<table class="w-full text-left">

<thead class="bg-gray-200">
<tr>
<th class="p-4">ID</th>
<th class="p-4">Student</th>
<th class="p-4">Student ID</th>
<th class="p-4">Total</th>
<th class="p-4">Paid</th>
<th class="p-4">Pending</th>
<th class="p-4">Status</th>
<th class="p-4">Action</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()): ?>

<tr class="border-b">

<td class="p-4"><?= $row['id'] ?></td>

<td class="p-4">
<?= htmlspecialchars($row['name']) ?>
</td>

<td class="p-4">
<?= htmlspecialchars($row['student_id']) ?>
</td>

<td class="p-4">
₹<?= number_format($row['total_fees'],2) ?>
</td>

<td class="p-4 text-green-600">
₹<?= number_format($row['paid_amount'],2) ?>
</td>

<td class="p-4 text-red-600">
₹<?= number_format($row['pending_amount'],2) ?>
</td>

<td class="p-4">
<?= htmlspecialchars($row['status']) ?>
</td>

<td class="p-4 whitespace-nowrap">

<a href="view.php?id=<?= $row['id'] ?>"
class="text-blue-600">View</a>

<a href="edit.php?id=<?= $row['id'] ?>"
class="text-green-600 ml-2">Edit</a>

<a href="delete.php?id=<?= $row['id'] ?>"
onclick="return confirm('Delete this fee record?')"
class="text-red-600 ml-2">Delete</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>
</table>
</div>

</div>
</body>
</html>
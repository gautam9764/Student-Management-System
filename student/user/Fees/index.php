<?php

require_once __DIR__ . "/../../../config/db.php";

$studentsResult = $conn->query(
    "SELECT id, name FROM students ORDER BY name"
);
$students = $studentsResult->fetch_all(MYSQLI_ASSOC);

$requestedStudentId = (int)($_GET['student_id'] ?? 0);
$selectedStudent = null;

foreach ($students as $student) {
    if ((int)$student['id'] === $requestedStudentId) {
        $selectedStudent = $student;
        break;
    }
}

$total = 0;
$paid = 0;
$pending = 0;
$result = null;

if ($selectedStudent) {
    $student_id = (int)$selectedStudent['id'];

    $stmt = $conn->prepare(
        "SELECT SUM(total_fees) AS total,
        SUM(paid_amount) AS paid,
        SUM(pending_amount) AS pending
        FROM fees WHERE student_id=?"
    );

    $stmt->bind_param("i", $student_id);
    $stmt->execute();

    $data = $stmt->get_result()->fetch_assoc();

    $total = $data['total'] ?? 0;
    $paid = $data['paid'] ?? 0;
    $pending = $data['pending'] ?? 0;

    $stmt = $conn->prepare(
        "SELECT * FROM fees
        WHERE student_id=? ORDER BY id DESC"
    );

    $stmt->bind_param("i", $student_id);
    $stmt->execute();

    $result = $stmt->get_result();
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<title>My Fees</title>
</head>

<body class="bg-gray-100 p-6">
        <!-- Header -->
        <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">

            <div>

                <h1 class="text-2xl sm:text-3xl font-bold text-[#192840]">
                    Attendance Management
                </h1>

                <p class="text-slate-500 mt-2">
                    Admin / Attendance
                </p>

            </div>

            <a href="../index.html"
                class="bg-[#192840] hover:bg-[#293c59] text-white px-6 py-3 rounded-xl transition">

                Dashboard

            </a>

        </header>


<div class="max-w-6xl mx-auto">

<h1 class="text-3xl font-bold mb-6">
Student Fees Dashboard
</h1>

<form method="GET" class="bg-white p-6 rounded-xl shadow mb-8">
<label for="student_id" class="block font-medium mb-2">Select Student</label>
<div class="flex flex-col sm:flex-row gap-3">
<select id="student_id" name="student_id" required
class="w-full border p-3 rounded-lg">
<option value="">Select a student</option>
<?php foreach ($students as $student): ?>
<option value="<?= (int)$student['id'] ?>"
<?= $selectedStudent && (int)$selectedStudent['id'] === (int)$student['id'] ? 'selected' : '' ?>>
<?= htmlspecialchars($student['name']) ?> (ID: <?= (int)$student['id'] ?>)
</option>
<?php endforeach; ?>
</select>
<button type="submit"
class="bg-blue-600 text-white px-5 py-3 rounded-lg">View Fees</button>
</div>
</form>

<?php if ($selectedStudent): ?>
<h2 class="text-xl font-bold mb-5">
Fees for <?= htmlspecialchars($selectedStudent['name']) ?>
(Student ID: <?= (int)$selectedStudent['id'] ?>)
</h2>

<div class="grid md:grid-cols-3 gap-5 mb-8">

<div class="bg-white p-6 rounded-xl shadow">
<p class="text-gray-500">Total Fees</p>
<h2 class="text-2xl font-bold text-blue-600">
₹<?= number_format($total,2) ?>
</h2>
</div>

<div class="bg-white p-6 rounded-xl shadow">
<p class="text-gray-500">Paid Fees</p>
<h2 class="text-2xl font-bold text-green-600">
₹<?= number_format($paid,2) ?>
</h2>
</div>

<div class="bg-white p-6 rounded-xl shadow">
<p class="text-gray-500">Pending Fees</p>
<h2 class="text-2xl font-bold text-red-600">
₹<?= number_format($pending,2) ?>
</h2>
</div>

</div>

<div class="bg-white p-6 rounded-xl shadow overflow-x-auto">

<h2 class="text-xl font-bold mb-5">
Fee Records
</h2>

<table class="w-full text-left">

<thead class="bg-gray-200">
<tr>
<th class="p-3">ID</th>
<th class="p-3">Total</th>
<th class="p-3">Paid</th>
<th class="p-3">Pending</th>
<th class="p-3">Status</th>
<th class="p-3">Action</th>
</tr>
</thead>

<tbody>

<?php if ($result->num_rows > 0): ?>
<?php while($row = $result->fetch_assoc()): ?>

<tr class="border-b">

<td class="p-3"><?= $row['id'] ?></td>

<td class="p-3">
₹<?= number_format($row['total_fees'],2) ?>
</td>

<td class="p-3 text-green-600">
₹<?= number_format($row['paid_amount'],2) ?>
</td>

<td class="p-3 text-red-600">
₹<?= number_format($row['pending_amount'],2) ?>
</td>

<td class="p-3">
<?= htmlspecialchars($row['status']) ?>
</td>

<td class="p-3">
<a href="history.php?fee_id=<?= (int)$row['id'] ?>&amp;student_id=<?= $student_id ?>"
class="text-blue-600">
Receipts
</a>
</td>

</tr>

<?php endwhile; ?>
<?php else: ?>
<tr>
<td class="p-3 text-center text-gray-500" colspan="6">No fee records found.</td>
</tr>
<?php endif; ?>

</tbody>
</table>

</div>
<?php elseif ($requestedStudentId > 0): ?>
<p class="bg-white p-6 rounded-xl shadow text-red-600">Student not found.</p>
<?php else: ?>
<p class="bg-white p-6 rounded-xl shadow text-gray-600">Select a student to view fee records.</p>
<?php endif; ?>
</div>

</body>
</html>
<?php

require_once __DIR__ . "/../../../config/db.php";

$message = "";

$students = $conn->query(
    "SELECT id, name FROM students ORDER BY name"
);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = (int)$_POST['student_id'];
    $total_fees = (float)$_POST['total_fees'];
    $paid_amount = (float)$_POST['paid_amount'];
    $due_date = $_POST['due_date'];

    if ($total_fees <= 0 ||
        $paid_amount < 0 ||
        $paid_amount > $total_fees) {

        $message = "Invalid fee amount.";

    } else {

        $pending = $total_fees - $paid_amount;

        $status = $pending == 0
            ? "Paid"
            : ($paid_amount > 0 ? "Partial" : "Pending");

        $stmt = $conn->prepare(
            "INSERT INTO fees
            (student_id,total_fees,paid_amount,
            pending_amount,status,due_date)
            VALUES (?,?,?,?,?,?)"
        );

        $stmt->bind_param(
            "idddss",
            $student_id,
            $total_fees,
            $paid_amount,
            $pending,
            $status,
            $due_date
        );

        if ($stmt->execute()) {

            $fee_id = $stmt->insert_id;

            if ($paid_amount > 0) {
                $method = "Cash";

                $payment = $conn->prepare(
                    "INSERT INTO fee_payments
                    (fee_id,student_id,amount,payment_method)
                    VALUES (?,?,?,?)"
                );

                $payment->bind_param(
                    "iids",
                    $fee_id,
                    $student_id,
                    $paid_amount,
                    $method
                );

                $payment->execute();
                $payment->close();
            }

            header("Location: index.php");
            exit;
        }

        $message = "Error adding fees.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
<title>Add Fees</title>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow">

<h1 class="text-2xl font-bold mb-6">
Add Student Fees
</h1>

<p class="text-red-600 mb-3">
<?= htmlspecialchars($message) ?>
</p>

<form method="POST" class="space-y-4">

<div>
<label class="block mb-2">Select Student</label>

<select name="student_id" required
class="w-full border p-3 rounded-lg">

<option value="">Select Student</option>

<?php while($s = $students->fetch_assoc()): ?>

<option value="<?= $s['id'] ?>">
<?= htmlspecialchars($s['name']) ?>
(Student ID: <?= htmlspecialchars($s['id']) ?>)
</option>

<?php endwhile; ?>

</select>
</div>

<div>
<label class="block mb-2">Total Fees</label>

<input type="number" name="total_fees"
min="0.01" step="0.01" required
class="w-full border p-3 rounded-lg">
</div>

<div>
<label class="block mb-2">Initial Paid Amount</label>

<input type="number" name="paid_amount"
value="0" min="0" step="0.01" required
class="w-full border p-3 rounded-lg">
</div>

<div>
<label class="block mb-2">Due Date</label>

<input type="date" name="due_date"
class="w-full border p-3 rounded-lg">
</div>

<button type="submit"
class="w-full bg-blue-600 text-white p-3 rounded-lg">
Save Fees
</button>

<a href="index.php"
class="block text-center text-gray-600">
Back
</a>

</form>
</div>

</body>
</html>
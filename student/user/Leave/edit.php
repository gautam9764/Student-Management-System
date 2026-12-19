
<?php
require_once __DIR__ . "/../../../config/db.php";

function leave_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$student_id = (int)($_GET['student_id'] ?? $_POST['student_id'] ?? 0);

$error = "";

$types = ['Sick Leave', 'Personal Leave', 'Emergency Leave', 'Other'];

// Fetch pending leave belonging to selected student
$stmt = mysqli_prepare(
    $conn,
    "SELECT leave_type, from_date, to_date, reason
     FROM leaves
     WHERE id = ? AND student_id = ? AND status = 'Pending'"
);

mysqli_stmt_bind_param($stmt, "ii", $id, $student_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $leave_type, $from_date, $to_date, $reason);

$found = mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if (!$found) {
    exit("Leave application not found or it cannot be edited.");
}

// Update leave
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_leave'])) {

    $leave_type = trim($_POST['leave_type'] ?? '');
    $from_date = $_POST['from_date'] ?? '';
    $to_date = $_POST['to_date'] ?? '';
    $reason = trim($_POST['reason'] ?? '');

    if (!in_array($leave_type, $types, true)) {
        $error = "Invalid leave type.";
    } elseif (
        !DateTime::createFromFormat('Y-m-d', $from_date) ||
        !DateTime::createFromFormat('Y-m-d', $to_date) ||
        $to_date < $from_date
    ) {
        $error = "Please enter valid dates.";
    } elseif ($reason === '') {
        $error = "Please enter leave reason.";
    } else {

        $update = mysqli_prepare(
            $conn,
            "UPDATE leaves
             SET leave_type = ?, from_date = ?, to_date = ?, reason = ?
             WHERE id = ? AND student_id = ? AND status = 'Pending'"
        );

        mysqli_stmt_bind_param(
            $update,
            "ssssii",
            $leave_type,
            $from_date,
            $to_date,
            $reason,
            $id,
            $student_id
        );

        if (mysqli_stmt_execute($update) && mysqli_stmt_affected_rows($update) >= 0) {
            mysqli_stmt_close($update);
            header("Location: index.php?student_id=$student_id&updated=1");
            exit;
        }

        $error = "Unable to update leave.";
        mysqli_stmt_close($update);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Edit Leave</title>
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

<main class="max-w-3xl mx-auto p-5 sm:p-8">

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-slate-200">
            <h1 class="text-2xl font-bold">Edit Leave Application</h1>
            <p class="text-sm text-slate-500 mt-2">Student Panel / Leave / Edit</p>
        </div>

        <form method="POST" class="p-6 space-y-5">

            <?php if ($error): ?>
                <div class="bg-red-100 text-red-700 p-3 rounded-lg">
                    <?= leave_h($error) ?>
                </div>
            <?php endif; ?>

            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="student_id" value="<?= $student_id ?>">

            <div>
                <label class="block font-medium mb-2">Leave Type</label>

                <select name="leave_type" required
                    class="w-full border border-slate-300 rounded-lg px-4 py-3">

                    <?php foreach ($types as $type): ?>
                        <option value="<?= leave_h($type) ?>"
                            <?= $leave_type === $type ? 'selected' : '' ?>>
                            <?= leave_h($type) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div>
                <label class="block font-medium mb-2">From Date</label>

                <input type="date" name="from_date"
                    value="<?= leave_h($from_date) ?>" required
                    class="w-full border border-slate-300 rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block font-medium mb-2">To Date</label>

                <input type="date" name="to_date"
                    value="<?= leave_h($to_date) ?>" required
                    class="w-full border border-slate-300 rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block font-medium mb-2">Reason</label>

                <textarea name="reason" rows="5" required
                    class="w-full border border-slate-300 rounded-lg px-4 py-3"><?= leave_h($reason) ?></textarea>
            </div>

            <div class="flex flex-wrap gap-3">

                <button type="submit" name="update_leave"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                    Update Leave
                </button>

                <a href="index.php?student_id=<?= $student_id ?>"
                    class="bg-slate-200 hover:bg-slate-300 px-6 py-3 rounded-lg">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</main>

</body>
</html>

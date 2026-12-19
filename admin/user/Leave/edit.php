
<?php
require_once __DIR__ . "/../../../config/db.php";

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$error = "";
$success = "";

// Fetch application
$stmt = mysqli_prepare(
    $conn,
    "SELECT leaves.*, students.name, students.email, students.phone
     FROM leaves
     INNER JOIN students ON leaves.student_id = students.id
     WHERE leaves.id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$leave = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$leave) {
    exit("Leave application not found.");
}

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_leave'])) {

    $status = $_POST['status'] ?? '';
    $remark = trim($_POST['admin_remark'] ?? '');

    if (!in_array($status, ['Pending', 'Approved', 'Rejected'], true)) {

        $error = "Invalid leave status.";

    } else {

        $update = mysqli_prepare(
            $conn,
            "UPDATE leaves
             SET status = ?, admin_remark = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param($update, "ssi", $status, $remark, $id);

        if (mysqli_stmt_execute($update)) {

            mysqli_stmt_close($update);

            header("Location: index.php?updated=1");
            exit;

        } else {

            $error = "Unable to update leave application.";
            mysqli_stmt_close($update);
        }
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Admin - Manage Leave</title>
</head>

<body class="min-h-screen bg-[#f3f6fb]">

<main class="max-w-3xl mx-auto p-4 sm:p-8">

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="p-6 border-b border-gray-200">
            <h1 class="text-2xl font-bold text-[#18243a]">
                Manage Leave Application
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Admin Portal / Leave / Manage
            </p>
        </div>

        <div class="p-6 space-y-5">

            <?php if ($error): ?>
                <div class="bg-red-100 text-red-700 p-3 rounded-lg">
                    <?= h($error) ?>
                </div>
            <?php endif; ?>

            <!-- Student Details -->
            <div class="bg-gray-50 p-5 rounded-xl space-y-3">

                <h2 class="font-bold text-lg text-gray-800">
                    Student Details
                </h2>

                <p><strong>Student Name:</strong> <?= h($leave['name']) ?></p>

                <p><strong>Student ID:</strong> <?= (int)$leave['student_id'] ?></p>

                <p><strong>Email:</strong> <?= h($leave['email']) ?></p>

                <p><strong>Phone:</strong> <?= h($leave['phone']) ?></p>

            </div>

            <!-- Leave Details -->
            <div class="bg-gray-50 p-5 rounded-xl space-y-3">

                <h2 class="font-bold text-lg text-gray-800">
                    Leave Details
                </h2>

                <p><strong>Leave Type:</strong> <?= h($leave['leave_type']) ?></p>

                <p><strong>From Date:</strong> <?= h($leave['from_date']) ?></p>

                <p><strong>To Date:</strong> <?= h($leave['to_date']) ?></p>

                <div>
                    <strong>Reason:</strong>
                    <p class="mt-1 text-gray-600"><?= nl2br(h($leave['reason'])) ?></p>
                </div>

                <p><strong>Applied At:</strong> <?= h($leave['created_at']) ?></p>

            </div>

            <!-- Update Status -->
            <form method="POST" class="space-y-5">

                <input type="hidden" name="id" value="<?= $id ?>">

                <div>
                    <label class="block font-medium mb-2">
                        Leave Status
                    </label>

                    <select name="status" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3">

                        <?php foreach (['Pending', 'Approved', 'Rejected'] as $status): ?>

                            <option value="<?= h($status) ?>"
                                <?= $leave['status'] === $status ? 'selected' : '' ?>>
                                <?= h($status) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div>
                    <label class="block font-medium mb-2">
                        Admin Remark
                    </label>

                    <textarea name="admin_remark" rows="4"
                        placeholder="Enter admin remark..."
                        class="w-full border border-gray-300 rounded-lg px-4 py-3"><?= h($leave['admin_remark']) ?></textarea>
                </div>

                <div class="flex flex-wrap gap-3">

                    <button type="submit" name="update_leave"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                        Update Leave
                    </button>

                    <a href="index.php"
                        class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-lg">
                        Back
                    </a>

                </div>

            </form>

        </div>

    </div>

</main>

</body>
</html>

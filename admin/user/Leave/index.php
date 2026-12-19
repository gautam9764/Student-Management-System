
<?php
require_once __DIR__ . "/../../../config/db.php";

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$filter = $_GET['status'] ?? 'All';

$allowed = ['All', 'Pending', 'Approved', 'Rejected'];

if (!in_array($filter, $allowed, true)) {
    $filter = 'All';
}

$sql = "SELECT leaves.*, students.name, students.email, students.phone
        FROM leaves
        INNER JOIN students ON leaves.student_id = students.id";

if ($filter !== 'All') {
    $sql .= " WHERE leaves.status = ?";
}

$sql .= " ORDER BY leaves.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);

if ($filter !== 'All') {
    mysqli_stmt_bind_param($stmt, "s", $filter);
}

mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);

// Dashboard counts
$count_sql = "SELECT
    COUNT(*) AS total,
    SUM(status = 'Pending') AS pending,
    SUM(status = 'Approved') AS approved,
    SUM(status = 'Rejected') AS rejected
    FROM leaves";

$counts = mysqli_query($conn, $count_sql);
$count = mysqli_fetch_assoc($counts);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Admin - Leave Management</title>
</head>

<body class="min-h-screen bg-[#f3f6fb]">

<header class="bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap justify-between items-center gap-3">

        <div>
            <h1 class="text-2xl font-bold text-[#18243a]">
                Leave Management
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Admin Portal / Leave
            </p>
        </div>

        <a href="../index.html"
           class="px-4 py-2 bg-[#18243a] text-white rounded-lg hover:bg-[#293852]">
            Dashboard
        </a>

    </div>
</header>

<main class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">

    <div class="mb-6">
        <h2 class="text-xl font-semibold text-gray-800">
            Student Leave Applications
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            View and manage all student leave requests.
        </p>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-7">

        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Leaves</p>
            <h3 class="text-3xl font-bold text-gray-800 mt-2">
                <?= (int)$count['total'] ?>
            </h3>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <p class="text-sm text-yellow-600">Pending</p>
            <h3 class="text-3xl font-bold text-yellow-600 mt-2">
                <?= (int)$count['pending'] ?>
            </h3>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <p class="text-sm text-green-600">Approved</p>
            <h3 class="text-3xl font-bold text-green-600 mt-2">
                <?= (int)$count['approved'] ?>
            </h3>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <p class="text-sm text-red-600">Rejected</p>
            <h3 class="text-3xl font-bold text-red-600 mt-2">
                <?= (int)$count['rejected'] ?>
            </h3>
        </div>

    </div>

    <!-- Filter -->
    <div class="bg-white rounded-xl border border-gray-200 p-4 mb-6">

        <div class="flex flex-wrap gap-3">

            <?php foreach ($allowed as $status): ?>

                <a href="?status=<?= urlencode($status) ?>"
                   class="px-4 py-2 rounded-lg text-sm font-medium
                   <?= $filter === $status
                       ? 'bg-[#18243a] text-white'
                       : 'bg-gray-100 text-gray-700 hover:bg-gray-200' ?>">

                    <?= h($status) ?>

                </a>

            <?php endforeach; ?>

        </div>

    </div>

    <!-- Leave Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="p-5 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">
                Leave Applications List
            </h3>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[1200px] text-sm text-left text-gray-600">

                <thead class="bg-[#18243a] text-white uppercase text-xs">

                    <tr>
                        <th class="px-5 py-4">ID</th>
                        <th class="px-5 py-4">Student</th>
                        <th class="px-5 py-4">Email</th>
                        <th class="px-5 py-4">Leave Type</th>
                        <th class="px-5 py-4">From Date</th>
                        <th class="px-5 py-4">To Date</th>
                        <th class="px-5 py-4">Reason</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Remark</th>
                        <th class="px-5 py-4 text-center">Action</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-200">

                    <?php if ($data && mysqli_num_rows($data) > 0): ?>

                        <?php while ($row = mysqli_fetch_assoc($data)): ?>

                            <?php
                            $status_class = match($row['status']) {
                                'Approved' => 'bg-green-100 text-green-700',
                                'Rejected' => 'bg-red-100 text-red-700',
                                default => 'bg-yellow-100 text-yellow-700'
                            };
                            ?>

                            <tr class="hover:bg-gray-50">

                                <td class="px-5 py-4 font-medium text-gray-900">
                                    <?= (int)$row['id'] ?>
                                </td>

                                <td class="px-5 py-4 font-semibold text-gray-900">
                                    <?= h($row['name']) ?>
                                    <p class="text-xs text-gray-500">
                                        ID: <?= (int)$row['student_id'] ?>
                                    </p>
                                </td>

                                <td class="px-5 py-4">
                                    <?= h($row['email']) ?>
                                </td>

                                <td class="px-5 py-4">
                                    <?= h($row['leave_type']) ?>
                                </td>

                                <td class="px-5 py-4">
                                    <?= h($row['from_date']) ?>
                                </td>

                                <td class="px-5 py-4">
                                    <?= h($row['to_date']) ?>
                                </td>

                                <td class="px-5 py-4 max-w-xs">
                                    <?= h($row['reason']) ?>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $status_class ?>">
                                        <?= h($row['status']) ?>
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <?= h($row['admin_remark'] ?: '-') ?>
                                </td>

                                <td class="px-5 py-4">

                                    <div class="flex items-center gap-2">

                                        <a href="edit.php?id=<?= (int)$row['id'] ?>"
                                           class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg">
                                            Manage
                                        </a>

                                        <form action="delete.php" method="POST"
                                              onsubmit="return confirm('Delete this leave application?')">

                                            <input type="hidden" name="id"
                                                   value="<?= (int)$row['id'] ?>">

                                            <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="10" class="text-center py-10 text-gray-500">
                                No Leave Applications Found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</main>

</body>
</html>

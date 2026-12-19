
<?php

require_once __DIR__ . "/../../../config/db.php";


// Escape function
function module_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Search
$search = trim($_GET['search'] ?? '');

// Fetch homework
$sql = "SELECT id, subject, end_day, subject_homework, created_at
        FROM homework
        WHERE subject LIKE CONCAT('%', ?, '%')
        OR subject_homework LIKE CONCAT('%', ?, '%')
        ORDER BY end_day ASC";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "ss", $search, $search);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>My Homework</title>
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

<main class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">

    <!-- Header -->
    <header class="flex flex-wrap justify-between items-center gap-3 mb-6">

        <div>
            <h1 class="text-2xl font-bold">My Homework</h1>
            <p class="text-sm text-slate-500 mt-1">Student Panel / Homework</p>
        </div>

        <a href="../Home.php"
           class="rounded-lg bg-slate-800 px-4 py-2 text-white hover:bg-slate-700">
            Dashboard
        </a>

    </header>


    <!-- Homework Search -->
    <section class="bg-white rounded-xl border border-slate-200 p-5 mb-6">

        <div class="flex flex-wrap justify-between items-center gap-4">

            <div>
                <h2 class="text-lg font-semibold">Homework List</h2>
                <p class="text-sm text-slate-500 mt-1">
                    View homework assigned by your teacher.
                </p>
            </div>

            <form method="GET" class="flex flex-wrap gap-2">

                <input
                    type="search"
                    name="search"
                    value="<?php echo module_h($search); ?>"
                    placeholder="Search homework..."
                    class="rounded-lg border border-slate-300 px-4 py-2 outline-none focus:border-blue-600">

                <button
                    type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                    Search
                </button>

                <a href="index.php"
                   class="rounded-lg bg-slate-200 px-4 py-2">
                    Reset
                </a>

            </form>

        </div>

    </section>


    <!-- Homework Records -->
    <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">

        <div class="p-5 border-b border-slate-200">
            <h2 class="text-lg font-semibold">Homework Records</h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[800px] text-sm text-left">

                <thead class="bg-slate-800 text-white uppercase text-xs">

                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Subject</th>
                        <th class="px-5 py-4">Homework Details</th>
                        <th class="px-5 py-4">End-Day</th>
                        <th class="px-5 py-4">Created At</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-200">

                    <?php if ($result && mysqli_num_rows($result) > 0): ?>

                        <?php $i = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>

                            <?php
                            $today = date('Y-m-d');
                            $end_day = $row['end_day'];

                            if ($end_day < $today) {
                                $status = "Overdue";
                                $status_class = "bg-red-100 text-red-700";
                            } elseif ($end_day == $today) {
                                $status = "Due Today";
                                $status_class = "bg-amber-100 text-amber-700";
                            } else {
                                $status = "Pending";
                                $status_class = "bg-green-100 text-green-700";
                            }
                            ?>

                            <tr class="hover:bg-slate-50 align-top">

                                <td class="px-5 py-4 font-medium">
                                    <?php echo $i++; ?>
                                </td>

                                <td class="px-5 py-4 font-semibold">
                                    <?php echo module_h($row['subject']); ?>
                                </td>

                                <td class="px-5 py-4 whitespace-pre-wrap max-w-md">
                                    <?php echo module_h($row['subject_homework']); ?>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <?php echo module_h($row['end_day']); ?>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <?php echo module_h($row['created_at']); ?>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-block rounded-full px-3 py-1 text-xs font-semibold <?php echo $status_class; ?>">
                                        <?php echo $status; ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6"
                                class="px-5 py-10 text-center text-slate-500">

                                No homework available.

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>

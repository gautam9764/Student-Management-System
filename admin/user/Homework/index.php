
<?php
require_once __DIR__ . "/../../../config/db.php";

// HTML escape function
function module_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Search and subject filter
$search = trim($_GET['search'] ?? '');
$filter_subject = trim($_GET['subject'] ?? '');

// Fetch subject names for filter dropdown
$subjects = [];

$subject_query = "SELECT DISTINCT subject FROM homework ORDER BY subject ASC";
$subject_result = mysqli_query($conn, $subject_query);

if ($subject_result) {
    while ($subject_row = mysqli_fetch_assoc($subject_result)) {
        $subjects[] = $subject_row['subject'];
    }
}

// Fetch homework records
$sql = "SELECT id, subject, end_day, subject_homework, created_at
        FROM homework
        WHERE (
            subject LIKE CONCAT('%', ?, '%')
            OR subject_homework LIKE CONCAT('%', ?, '%')
        )
        AND (? = '' OR subject = ?)
        ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $search,
    $search,
    $filter_subject,
    $filter_subject
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Homework Management</title>
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

<main class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">

    <!-- Header -->
    <header class="flex flex-wrap justify-between items-center gap-3 mb-6">

        <div>
            <h1 class="text-2xl font-bold">Homework Management</h1>
            <p class="text-sm text-slate-500 mt-1">Admin / Teacher</p>
        </div>

        <a href="../Home.php"
           class="rounded-lg bg-slate-800 px-4 py-2 text-white hover:bg-slate-700">
            Dashboard
        </a>

    </header>


    <!-- Add Homework Form -->
    <section class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 mb-6">

        <h2 class="text-lg font-semibold mb-4">Add Homework</h2>

        <form action="Homework_insert.php"
              method="POST"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- Subject -->
            <div>
                <label for="subject" class="block text-sm font-medium mb-2">
                    Subject
                </label>

                <input
                    type="text"
                    id="subject"
                    name="subject"
                    required
                    maxlength="150"
                    placeholder="Enter subject"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100">
            </div>


            <!-- End Day -->
            <div>
                <label for="end_day" class="block text-sm font-medium mb-2">
                    End-Day
                </label>

                <input
                    type="date"
                    name="end_day"
                    id="end_day"
                    min="<?php echo date('Y-m-d'); ?>"
                    required
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100">
            </div>


            <!-- Homework Details -->
            <div class="md:col-span-3">

                <label for="subject_homework"
                       class="block text-sm font-medium mb-2">
                    Homework details
                </label>

                <textarea
                    id="subject_homework"
                    name="subject_homework"
                    required
                    maxlength="60000"
                    rows="4"
                    placeholder="Enter homework details"
                    class="w-full rounded-xl border border-slate-300 p-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100"></textarea>

            </div>


            <!-- Submit -->
            <button
                type="submit"
                class="md:col-span-3 w-fit rounded-lg bg-blue-600 px-5 py-3 font-medium text-white hover:bg-blue-700">

                + Add Homework

            </button>

        </form>

    </section>


    <!-- Homework Records -->
    <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">

        <div class="p-5 border-b border-slate-200 flex flex-wrap justify-between items-center gap-4">

            <h2 class="text-lg font-semibold">Homework Records</h2>


            <!-- Search Form -->
            <form method="GET" class="flex flex-wrap gap-2">

                <input
                    type="search"
                    name="search"
                    value="<?php echo module_h($search); ?>"
                    placeholder="Search homework"
                    class="rounded-lg border border-slate-300 px-3 py-2">


                <select
                    name="subject"
                    class="rounded-lg border border-slate-300 px-3 py-2">

                    <option value="">All subjects</option>

                    <?php foreach ($subjects as $subject): ?>

                        <option
                            value="<?php echo module_h($subject); ?>"
                            <?php echo ($filter_subject === $subject) ? 'selected' : ''; ?>>

                            <?php echo module_h($subject); ?>

                        </option>

                    <?php endforeach; ?>

                </select>


                <button
                    type="submit"
                    class="rounded-lg bg-slate-800 px-4 py-2 text-white hover:bg-slate-700">

                    Search

                </button>

                <a href="index.php"
                   class="rounded-lg bg-slate-200 px-4 py-2 text-slate-700">

                    Reset

                </a>

            </form>

        </div>


        <!-- Table -->
        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-sm text-left">

                <thead class="bg-slate-800 text-white uppercase text-xs">

                    <tr>
                        <th class="px-5 py-4">ID</th>
                        <th class="px-5 py-4">Subject</th>
                        <th class="px-5 py-4">End-Day</th>
                        <th class="px-5 py-4">Homework</th>
                        <th class="px-5 py-4">Created</th>
                        <th class="px-5 py-4">Actions</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-200">

                    <?php if ($result && mysqli_num_rows($result) > 0): ?>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>

                            <tr class="hover:bg-slate-50 align-top">

                                <td class="px-5 py-4 font-medium">
                                    <?php echo module_h($row['id']); ?>
                                </td>


                                <td class="px-5 py-4 font-medium">
                                    <?php echo module_h($row['subject']); ?>
                                </td>


                                <td class="px-5 py-4 whitespace-nowrap">
                                    <?php echo module_h($row['end_day']); ?>
                                </td>


                                <td class="px-5 py-4 whitespace-pre-wrap max-w-md">
                                    <?php echo module_h($row['subject_homework']); ?>
                                </td>


                                <td class="px-5 py-4 whitespace-nowrap">
                                    <?php echo module_h($row['created_at']); ?>
                                </td>


                                <td class="px-5 py-4">

                                    <div class="flex items-center gap-2">

                                        <a
                                            href="Homework_edit.php?id=<?php echo urlencode($row['id']); ?>"
                                            class="rounded-md bg-amber-100 px-3 py-1.5 font-medium text-amber-800">

                                            Edit

                                        </a>


                                        <form
                                            action="Homework_delete.php"
                                            method="POST"
                                            onsubmit="return confirm('Delete this homework record?');">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?php echo module_h($row['id']); ?>">

                                            <button
                                                type="submit"
                                                class="rounded-md bg-red-100 px-3 py-1.5 font-medium text-red-800">

                                                Delete

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6"
                                class="px-5 py-10 text-center text-slate-500">

                                No homework records found.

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


<?php
require_once __DIR__ . "/../../../config/db.php";

// Search
$search = trim($_GET['search'] ?? '');

// Fetch Exam Records
$sql = "SELECT * FROM exam
        WHERE subject LIKE ?
        ORDER BY exam_date ASC";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query Error: " . mysqli_error($conn));
}

$search_value = "%" . $search . "%";

mysqli_stmt_bind_param($stmt, "s", $search_value);
mysqli_stmt_execute($stmt);

$data = mysqli_stmt_get_result($stmt);
$total = mysqli_num_rows($data);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Admin - Exam Management</title>
</head>

<body class="min-h-screen bg-[#f1f5fc] text-slate-800">

<main id="top" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Header -->
    <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">

        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#192840]">
                Exam Management
            </h1>

            <p class="text-slate-500 mt-2">
                Admin / Teacher
            </p>
        </div>

        <a href="../index.html"
           class="bg-[#192840] hover:bg-[#293c59] text-white px-6 py-3 rounded-xl transition">

            Dashboard

        </a>

    </header>


    <!-- Add Exam -->
    <section class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-8 shadow-sm mb-8">

        <div class="mb-7">
            <h2 class="text-2xl font-bold text-slate-800">
                Add Exam
            </h2>

            <p class="text-sm text-slate-500 mt-2">
                Create and manage your exam schedule.
            </p>
        </div>


        <form action="./Exam_insert.php"
              method="POST"
              class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">


            <!-- Subject -->
            <div>

                <label for="subject"
                       class="block text-sm font-semibold text-slate-700 mb-2">

                    Subject

                </label>

                <input
                    type="text"
                    name="subject"
                    id="subject"
                    placeholder="Enter subject name"
                    maxlength="150"
                    required
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition">

            </div>


            <!-- Exam Date -->
            <div>

                <label for="exam_date"
                       class="block text-sm font-semibold text-slate-700 mb-2">

                    Exam Date

                </label>

                <input
                    type="date"
                    name="exam_date"
                    id="exam_date"
                    required
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition">

            </div>


            <!-- Exam Time -->
            <div>

                <label for="exam_time"
                       class="block text-sm font-semibold text-slate-700 mb-2">

                    Exam Time

                </label>

                <input
                    type="time"
                    name="exam_time"
                    id="exam_time"
                    required
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition">

            </div>


            <!-- Submit Button -->
            <div class="md:col-span-2 xl:col-span-3 pt-2">

                <button
                    type="submit"
                    class="inline-flex justify-center items-center gap-2 w-full sm:w-auto px-8 py-4 rounded-xl bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-bold shadow-lg shadow-blue-200 transition duration-300">

                    + Add Exam

                </button>

            </div>

        </form>

    </section>


    <!-- Exam Records -->
    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">


        <!-- Records Header -->
        <div class="p-5 sm:p-7 border-b border-slate-200">

            <h2 class="text-2xl font-bold text-slate-800">
                Exam Records
            </h2>

            <p class="text-sm text-slate-500 mt-2">
                View, search and manage all exam schedules.
            </p>

        </div>


        <!-- Search -->
        <div class="p-5 sm:p-7">

            <form method="GET"
                  action="index.php"
                  class="grid grid-cols-1 sm:grid-cols-2 gap-4">


                <div>

                    <label for="search"
                           class="block text-sm font-semibold text-slate-700 mb-2">

                        Search Subject

                    </label>

                    <input
                        type="search"
                        name="search"
                        id="search"
                        value="<?php echo htmlspecialchars($search); ?>"
                        placeholder="Search subject..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition">

                </div>


                <!-- Search Button -->
                <div class="flex items-end gap-2">

                    <button
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-xl transition duration-300">

                        Search Records

                    </button>

                    <a href="index.php"
                       class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold py-3 px-6 rounded-xl transition">

                        Reset

                    </a>

                </div>

            </form>

        </div>


        <!-- Records Table -->
        <div class="overflow-x-auto">

            <table class="w-full min-w-[700px] text-left">


                <!-- Table Head -->
                <thead class="bg-slate-50 border-y border-slate-200">

                    <tr class="text-sm text-slate-600">

                        <th class="px-6 py-4 font-bold">ID</th>

                        <th class="px-6 py-4 font-bold">Subject</th>

                        <th class="px-6 py-4 font-bold">Exam Date</th>

                        <th class="px-6 py-4 font-bold">Exam Time</th>

                        <th class="px-6 py-4 font-bold">Created At</th>

                    </tr>

                </thead>


                <!-- Table Body -->
                <tbody class="divide-y divide-slate-100 text-sm">

                    <?php if ($total > 0): ?>

                        <?php while ($row = mysqli_fetch_assoc($data)): ?>

                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-6 py-5 text-slate-600">

                                    <?php echo htmlspecialchars($row['id']); ?>

                                </td>


                                <td class="px-6 py-5">

                                    <span class="bg-blue-50 text-blue-700 px-3 py-1.5 rounded-lg font-medium">

                                        <?php echo htmlspecialchars($row['subject']); ?>

                                    </span>

                                </td>


                                <td class="px-6 py-5 font-semibold text-slate-800">

                                    <?php echo htmlspecialchars($row['exam_date']); ?>

                                </td>


                                <td class="px-6 py-5 text-slate-700">

                                    <?php echo htmlspecialchars(date('h:i A', strtotime($row['exam_time']))); ?>

                                </td>


                                <td class="px-6 py-5 whitespace-nowrap text-slate-600">

                                    <?php echo htmlspecialchars($row['created_at']); ?>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5"
                                class="text-center py-10 text-slate-500">

                                No Exam Records Found!

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- Records Footer -->
        <div class="p-5 sm:p-6 border-t border-slate-200 flex flex-col sm:flex-row justify-between items-center gap-3">

            <p class="text-sm text-slate-500">

                Total Exam Records: <?php echo $total; ?>

            </p>

            <a href="#top"
               class="text-blue-600 hover:text-blue-800 font-semibold text-sm">

                Back to Top ↑

            </a>

        </div>

    </section>

</main>

</body>
</html>

<?php

mysqli_stmt_close($stmt);

?>

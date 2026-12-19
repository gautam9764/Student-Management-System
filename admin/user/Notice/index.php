
<?php

require_once __DIR__ . "/../../../config/db.php";

// Search
$search = trim($_GET['search'] ?? '');

// Fetch Notice Records
$sql = "SELECT * FROM notice
        WHERE title LIKE ?
        OR course LIKE ?
        ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query Error: " . mysqli_error($conn));
}

$search_value = "%" . $search . "%";

mysqli_stmt_bind_param($stmt, "ss", $search_value, $search_value);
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

    <title>Admin - Notice Management</title>
</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

<main id="top" class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">

    <!-- Header -->
    <header class="flex flex-wrap justify-between items-center gap-3 mb-6">

        <div>
            <h1 class="text-2xl font-bold">Notice Management</h1>
            <p class="text-sm text-slate-500 mt-1">Admin / Teacher</p>
        </div>

        <a href="../Home.php"
           class="rounded-lg bg-slate-800 px-4 py-2 text-white hover:bg-slate-700">
            Dashboard
        </a>

    </header>


    <!-- Page Heading -->
    <div class="mb-6">
        <h2 class="text-xl font-semibold text-slate-800">
            Upload Student Notice
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Upload PDF notices for students.
        </p>
    </div>


    <!-- Upload Form -->
    <section class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6 mb-8">

        <form action="notice_insert.php"
              method="POST"
              enctype="multipart/form-data"
              class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- Title -->
            <div class="md:col-span-2">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Notice Title
                </label>

                <input
                    type="text"
                    name="title"
                    required
                    maxlength="150"
                    placeholder="Enter notice title"
                    class="w-full border border-gray-300 rounded-lg p-3 outline-none focus:ring-2 focus:ring-blue-500">

            </div>


            <!-- Description -->
            <div class="md:col-span-2">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="4"
                    placeholder="Enter notice details"
                    class="w-full border border-gray-300 rounded-lg p-3 outline-none focus:ring-2 focus:ring-blue-500"></textarea>

            </div>


            <!-- PDF -->
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Upload PDF
                </label>

                <input
                    type="file"
                    name="pdf_file"
                    accept=".pdf,application/pdf"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3 bg-gray-50">

                <p class="text-xs text-gray-500 mt-2">
                    PDF format only. Maximum 5 MB.
                </p>

            </div>


            <!-- Course -->
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Course
                </label>

                <input
                    type="text"
                    name="course"
                    required
                    maxlength="100"
                    placeholder="Enter course name"
                    class="w-full border border-gray-300 rounded-lg p-3 outline-none focus:ring-2 focus:ring-blue-500">

            </div>


            <!-- End Date -->
            <div>

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    End Date
                </label>

                <input
                    type="date"
                    name="end_time"
                    id="end_time"
                    min="<?php echo date('Y-m-d'); ?>"
                    required
                    class="w-full border border-gray-300 rounded-lg p-3 outline-none focus:ring-2 focus:ring-blue-500">

            </div>


            <!-- Button -->
            <div class="md:col-span-2">

                <button
                    type="submit"
                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">

                    + Upload Notice

                </button>

            </div>

        </form>

    </section>


    <!-- Notice Records -->
    <section class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <!-- Header -->
        <div class="p-5 border-b border-gray-200 flex flex-wrap justify-between items-center gap-4">

            <div>
                <h2 class="text-lg font-semibold text-slate-800">
                    Uploaded Notices
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    View and manage all student notices.
                </p>
            </div>


            <!-- Search -->
            <form method="GET" action="index.php" class="flex flex-wrap gap-2">

                <input
                    type="search"
                    name="search"
                    value="<?php echo htmlspecialchars($search); ?>"
                    placeholder="Search notice..."
                    class="rounded-lg border border-gray-300 px-3 py-2 outline-none focus:ring-2 focus:ring-blue-500">

                <button
                    type="submit"
                    class="rounded-lg bg-slate-800 px-4 py-2 text-white hover:bg-slate-700">

                    Search

                </button>

                <a href="index.php"
                   class="rounded-lg bg-gray-200 px-4 py-2 text-gray-700">

                    Reset

                </a>

            </form>

        </div>


        <!-- Table -->
        <div class="overflow-x-auto">

            <table class="w-full min-w-[900px] text-sm text-left text-gray-600">

                <thead class="bg-slate-800 text-white uppercase text-xs">

                    <tr>
                        <th class="px-5 py-4">ID</th>
                        <th class="px-5 py-4">Title</th>
                        <th class="px-5 py-4">Description</th>
                        <th class="px-5 py-4">Course</th>
                        <th class="px-5 py-4">End Date</th>
                        <th class="px-5 py-4">PDF</th>
                        <th class="px-5 py-4">Actions</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-200">

                    <?php if ($total > 0): ?>

                        <?php while ($row = mysqli_fetch_assoc($data)): ?>

                            <tr class="hover:bg-gray-50">

                                <td class="px-5 py-4 font-medium">
                                    <?php echo htmlspecialchars($row['id']); ?>
                                </td>


                                <td class="px-5 py-4 font-semibold text-gray-900">
                                    <?php echo htmlspecialchars($row['title']); ?>
                                </td>


                                <td class="px-5 py-4">
                                    <?php echo htmlspecialchars($row['description'] ?? ''); ?>
                                </td>


                                <td class="px-5 py-4 text-blue-600 font-semibold">
                                    <?php echo htmlspecialchars($row['course']); ?>
                                </td>


                                <td class="px-5 py-4 whitespace-nowrap">
                                    <?php echo htmlspecialchars($row['end_time']); ?>
                                </td>


                                <td class="px-5 py-4">

                                    <a
                                        href="<?php echo htmlspecialchars($row['pdf_file']); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-blue-600 hover:underline">

                                        View PDF

                                    </a>

                                </td>


                                <td class="px-5 py-4">

                                    <div class="flex items-center gap-2">

                                        <a
                                            href="notice_edit.php?id=<?php echo urlencode($row['id']); ?>"
                                            class="px-3 py-1.5 bg-amber-100 text-amber-700 rounded-md hover:bg-amber-200 font-medium">

                                            Edit

                                        </a>


                                        <form
                                            action="notice_delete.php"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this notice?')">

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?php echo htmlspecialchars($row['id']); ?>">

                                            <button
                                                type="submit"
                                                class="px-3 py-1.5 bg-red-100 text-red-700 rounded-md hover:bg-red-200 font-medium">

                                                Delete

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7"
                                class="px-5 py-10 text-center text-gray-500">

                                No notices uploaded yet.

                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


        <!-- Footer -->
        <div class="p-5 border-t border-gray-200 flex justify-between items-center">

            <p class="text-sm text-gray-500">
                Total Notice Records: <?php echo $total; ?>
            </p>

            <a href="#top"
               class="text-blue-600 hover:text-blue-800 font-semibold text-sm">

                Back to Top ↑

            </a>

        </div>

    </section>


    <p class="text-center text-sm text-gray-500 mt-6">
        Student Management System | Admin Panel
    </p>

</main>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>

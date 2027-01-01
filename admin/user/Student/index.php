<?php
require_once __DIR__ . "/../../../config/db.php";


$sql = "SELECT * FROM students";
$data = mysqli_query($conn, $sql);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Admin - Students</title>
</head>

<body class="min-h-screen bg-[#f3f6fb]">

    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap justify-between items-center gap-3">

            <div>
                <h1 class="text-2xl font-bold text-[#18243a]">
                    Student Management
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Admin Portal / Students
                </p>
            </div>

            <a href="index.html"
                class="px-4 py-2 bg-[#18243a] text-white rounded-lg hover:bg-[#293852] transition">
                Dashboard
            </a>

        </div>
    </header>


    <!-- Main Content -->
    <main class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">

        <!-- Page Title -->
        <div class="flex flex-wrap justify-between items-center gap-3 mb-6">

            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Students List
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    View and manage student records
                </p>
            </div>

            <a href="/../Student-Management-System/student/registration/"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                + Add Student
            </a>

        </div>


        <!-- Table Container -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left text-gray-600">

                    <!-- Table Header -->
                    <thead class="bg-[#18243a] text-white uppercase text-xs">
                        <tr>
                            <th class="px-5 py-4">ID</th>
                            <th class="px-5 py-4">Name</th>
                            <th class="px-5 py-4">Gender</th>
                            <th class="px-5 py-4">Email</th>
                            <th class="px-5 py-4">Phone</th>
                            <th class="px-5 py-4">Course</th>
                            <th class="px-5 py-4 text-center" colspan="2">Action</th>
                        </tr>
                    </thead>


                    <!-- Table Body -->
                    <tbody class="divide-y divide-gray-200">

                        <?php if ($data && mysqli_num_rows($data) > 0) { ?>

                            <?php while ($row = mysqli_fetch_assoc($data)) { ?>

                                <tr class="hover:bg-gray-50 transition">

                                    <td class="px-5 py-4 font-medium text-gray-900">
                                        <?= htmlspecialchars($row["id"]) ?>
                                    </td>

                                    <td class="px-5 py-4 font-medium text-gray-900">
                                        <?= htmlspecialchars($row["name"]) ?>
                                    </td>

                                    <td class="px-5 py-4">
                                        <?= htmlspecialchars($row["gender"]) ?>
                                    </td>

                                    <td class="px-5 py-4">
                                        <?= htmlspecialchars($row["email"]) ?>
                                    </td>

                                    <td class="px-5 py-4">
                                        <?= htmlspecialchars($row["phone"]) ?>
                                    </td>

                                    <td class="px-5 py-4">
                                        <?= htmlspecialchars($row["course"]) ?>
                                    </td>


                                    <!-- Update -->
                                    <td class="px-3 py-4 text-center">

                                        <a href="Student_edit.php?id=<?= urlencode($row['id']) ?>"
                                            class="inline-block px-3 py-1.5 bg-amber-100 text-amber-700 rounded-md hover:bg-amber-200 font-medium">
                                            Edit
                                        </a>

                                    </td>


                                    <!-- Delete -->
                                    <td class="px-3 py-4 text-center">

                                        <a href="Student_delet.php?id=<?= urlencode($row['id']) ?>"
                                            onclick="return confirm('Are you sure you want to delete this student?')"
                                            class="inline-block px-3 py-1.5 bg-red-100 text-red-700 rounded-md hover:bg-red-200 font-medium">
                                            Delete
                                        </a>

                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center">

                                    <div class="text-gray-500 text-base">
                                        No student records found.
                                    </div>

                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- Footer Text -->
        <p class="text-center text-sm text-gray-500 mt-6">
            Student Management System | Admin Panel
        </p>

    </main>

</body>

</html>
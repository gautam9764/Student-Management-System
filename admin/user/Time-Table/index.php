<?php

require_once __DIR__ . "/../../../config/db.php";


$sql = "SELECT * FROM timetable";
$data = mysqli_query($conn , $sql);

$total = mysqli_num_rows($data);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Admin - Time Table Management</title>
</head>

<body class="min-h-screen bg-[#f1f5fc] text-slate-800">

    <main id="top" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">

            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#192840]">
                    Time-Table Management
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

        <!-- Add Timetable Record -->
        <section class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-8 shadow-sm mb-8">

            <div class="mb-7">
                <h2 class="text-2xl font-bold text-slate-800">
                    Add Timetable Record
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    Create and manage your class schedule.
                </p>
            </div>

            <form action="./Time-Table_insert.php" method="POST"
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
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition">
                </div>

                <!-- Task -->
                <div>
                    <label for="task"
                        class="block text-sm font-semibold text-slate-700 mb-2">
                        Task
                    </label>

                    <textarea
                        name="task"
                        id="task"
                        rows="3"
                        placeholder="Enter task details"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition resize-y"></textarea>
                </div>

                <!-- End Time -->
                <div>
                    <label for="end_time"
                        class="block text-sm font-semibold text-slate-700 mb-2">
                        End Time
                    </label>

                    <!-- <input
                        type="time"
                        name="end_time"
                        id="end_time"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition"> -->
                     <input
                type="date"
                name="end_time"
                value="<?php echo date('Y-m-d'); ?>"
                required
                class="w-full md:w-1/2 rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100">
                </div>

                <!-- Submit Button -->
                <div class="md:col-span-2 xl:col-span-3 pt-2">

                    <button type="submit"
                        class="inline-flex justify-center items-center gap-2 w-full sm:w-auto px-8 py-4 rounded-xl bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-bold shadow-lg shadow-blue-200 transition duration-300">

                        + Add Timetable

                    </button>

                </div>

            </form>

        </section>

        <!-- Timetable Records -->
        <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

            <!-- Records Header -->
            <div class="p-5 sm:p-7 border-b border-slate-200">

                <h2 class="text-2xl font-bold text-slate-800">
                    Timetable Records
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    View, search and manage all timetable records.
                </p>

            </div>

            <!-- Search -->
            <div class="p-5 sm:p-7">

                <form method="GET" action="index.php"
                    class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <!-- Search Subject -->
                    <div>
                        <label for="search"
                            class="block text-sm font-semibold text-slate-700 mb-2">
                            Search Subject
                        </label>

                        <input
                            type="search"
                            name="search"
                            id="search"
                            placeholder="Search subject..."
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100 transition">
                    </div>

                    <!-- Search Button -->
                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-xl transition duration-300">
                            Search Records
                        </button>
                    </div>

                </form>

            </div>

            <!-- Records Table -->
            <div class="overflow-x-auto">

                <table class="w-full min-w-[650px] text-left">

                    <!-- Table Head -->
                    <thead class="bg-slate-50 border-y border-slate-200">

                        <tr class="text-sm text-slate-600">

                            <th class="px-6 py-4 font-bold">ID</th>

                            <th class="px-6 py-4 font-bold">Subject</th>

                            <th class="px-6 py-4 font-bold">Task</th>

                            <th class="px-6 py-4 font-bold">End Time</th>

                            <th class="px-6 py-4 font-bold text-center">Action</th>

                        </tr>

                    </thead>
                <?php if($total !== 0){ ?>
                    <?php while($row =  mysqli_fetch_assoc($data)){ ?>
                        <tbody class="divide-y divide-slate-100 text-sm">

                            <!-- Sample Record -->
                            <tr class="hover:bg-slate-50 transition">

                                <td class="px-6 py-5 text-slate-600">1</td>

                                <td class="px-6 py-5">
                                    <span class="bg-blue-50 text-blue-700 px-3 py-1.5 rounded-lg font-medium">
                                        <?php echo htmlspecialchars($row["subject"]); ?>
                                    </span>
                                </td>

                                <td class="px-6 py-5 text-slate-700">
                                    <?php echo htmlspecialchars($row["task"]); ?>
                                </td>

                                <td class="px-6 py-5 font-semibold text-slate-800">
                                    <?php echo htmlspecialchars($row["end_time"]); ?>
                                </td>

                                <td class="px-6 py-5">

                                    <div class="flex justify-center gap-2">

                                        <a href="./Time-Table_edit.php?id=<?= $row['id'] ?>"
                                            class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg font-medium transition">
                                            Edit
                                        </a>
                                        <a href="./Time-Table_delete.php?id=<?= $row['id'] ?>"
                                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-medium transition">
                                            Delete
                                        </a>


                                    </div>

                                </td>

                            </tr>

                        </tbody>
                    <?php } ?>
                <?php }else{ ?>
                        <tbody>
                            <tr >
                                <td colspan="5" class="text-center py-6 text-slate-500">
                                    No Timetable Records Found!
                                </td>
                            </tr>
                        </tbody>
                <?php } ?>
                    <!-- Table Body -->


                </table>

            </div>

            <!-- Records Footer -->
            <div class="p-5 sm:p-6 border-t border-slate-200 flex flex-col sm:flex-row justify-between items-center gap-3">

                <p class="text-sm text-slate-500">
                    Showing sample timetable records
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

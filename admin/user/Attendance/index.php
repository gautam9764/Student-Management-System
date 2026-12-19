
<?php
require_once __DIR__ . "/../../../config/db.php";

// Selected Attendance Date
$show_date = $_GET['date'] ?? date('Y-m-d');

$date_check = DateTime::createFromFormat('Y-m-d', $show_date);

if (!$date_check || $date_check->format('Y-m-d') !== $show_date) {
    $show_date = date('Y-m-d');
}

// Fetch All Students
$sql = "SELECT * FROM students ORDER BY id ASC";
$data = mysqli_query($conn, $sql);

if (!$data) {
    die("Student Database Error: " . mysqli_error($conn));
}

$total = mysqli_num_rows($data);

// Fetch Existing Attendance For Selected Date
$existing_sql = "SELECT student_id, status
                 FROM attendance
                 WHERE attendance_date = ?";

$existing_stmt = mysqli_prepare($conn, $existing_sql);

mysqli_stmt_bind_param($existing_stmt, "s", $show_date);
mysqli_stmt_execute($existing_stmt);
mysqli_stmt_bind_result($existing_stmt, $existing_student_id, $existing_status);

$existing_attendance = [];

while (mysqli_stmt_fetch($existing_stmt)) {
    $existing_attendance[$existing_student_id] = $existing_status;
}

mysqli_stmt_close($existing_stmt);

// Fetch Saved Attendance Records
$records_sql = "SELECT
                    attendance.id,
                    attendance.student_id,
                    students.name,
                    attendance.attendance_date,
                    attendance.status,
                    attendance.created_at
                FROM attendance
                INNER JOIN students
                ON attendance.student_id = students.id
                WHERE attendance.attendance_date = ?
                ORDER BY attendance.id DESC";

$records_stmt = mysqli_prepare($conn, $records_sql);

mysqli_stmt_bind_param($records_stmt, "s", $show_date);
mysqli_stmt_execute($records_stmt);

mysqli_stmt_bind_result(
    $records_stmt,
    $record_id,
    $record_student_id,
    $record_name,
    $record_date,
    $record_status,
    $record_created_at
);

$records = [];

$present_count = 0;
$absent_count = 0;

while (mysqli_stmt_fetch($records_stmt)) {

    $records[] = [
        'id' => $record_id,
        'student_id' => $record_student_id,
        'name' => $record_name,
        'attendance_date' => $record_date,
        'status' => $record_status,
        'created_at' => $record_created_at
    ];

    if ($record_status == "Present") {
        $present_count++;
    } else {
        $absent_count++;
    }

}

mysqli_stmt_close($records_stmt);

$attendance_total = count($records);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Admin - Attendance Management</title>

</head>

<body class="min-h-screen bg-[#f1f5fc] text-slate-800">

    <main id="top" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">

            <div>

                <h1 class="text-2xl sm:text-3xl font-bold text-[#192840]">
                    Attendance Management
                </h1>

                <p class="text-slate-500 mt-2">
                    Admin / Attendance
                </p>

            </div>

            <a href="../index.html"
                class="bg-[#192840] hover:bg-[#293c59] text-white px-6 py-3 rounded-xl transition">

                Dashboard

            </a>

        </header>

        <!-- Mark Attendance -->
        <section class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-8 shadow-sm mb-8">

            <div class="mb-7">

                <h2 class="text-2xl font-bold text-slate-800">
                    Mark Student Attendance
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    Select date and mark attendance for all students.
                </p>

            </div>

            <form action="./Attendance_insert.php" method="POST">

                <!-- Date -->
                <div class="mb-7">

                    <label for="attendance_date"
                        class="block text-sm font-semibold text-slate-700 mb-2">

                        Attendance Date

                    </label>

                    <input
                        type="date"
                        name="attendance_date"
                        id="attendance_date"
                        value="<?php echo htmlspecialchars($show_date); ?>"
                        required
                        class="w-full md:w-1/2 rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100">

                </div>

                <!-- Students Table -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">

                    <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row justify-between gap-3">

                        <div>

                            <h3 class="text-lg font-bold text-slate-800">
                                All Students
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">
                                Manage student attendance.
                            </p>

                        </div>

                        <div class="bg-blue-50 text-blue-700 px-4 py-2 rounded-lg font-semibold text-sm">

                            Total Students: <?php echo $total; ?>

                        </div>

                    </div>

                    <div class="overflow-x-auto">

                        <table class="w-full min-w-[650px] text-left">

                            <thead class="bg-slate-50 border-b border-slate-200">

                                <tr class="text-sm text-slate-600">

                                    <th class="px-6 py-4 font-bold">No.</th>

                                    <th class="px-6 py-4 font-bold">Student ID</th>

                                    <th class="px-6 py-4 font-bold">Student Name</th>

                                    <th class="px-6 py-4 font-bold">Attendance Status</th>

                                </tr>

                            </thead>

                            <tbody class="divide-y divide-slate-100 text-sm">

                                <?php if ($total > 0) { ?>

                                    <?php $i = 1; ?>

                                    <?php while ($row = mysqli_fetch_assoc($data)) { ?>

                                        <?php
                                        $student_id = $row['id'];

                                        $current_status = $existing_attendance[$student_id] ?? 'Present';
                                        ?>

                                        <tr class="hover:bg-slate-50 transition">

                                            <td class="px-6 py-5">
                                                <?php echo $i++; ?>
                                            </td>

                                            <td class="px-6 py-5 font-medium text-slate-700">
                                                <?php echo htmlspecialchars($row['id']); ?>
                                            </td>

                                            <td class="px-6 py-5 font-semibold text-slate-800">
                                                <?php echo htmlspecialchars($row['name']); ?>
                                            </td>

                                            <td class="px-6 py-5">

                                                <div class="flex items-center gap-6">

                                                    <!-- Present -->
                                                    <label class="flex items-center gap-2 cursor-pointer">

                                                        <input
                                                            type="radio"
                                                            name="attendance[<?php echo $student_id; ?>]"
                                                            value="Present"
                                                            <?php echo ($current_status == 'Present') ? 'checked' : ''; ?>
                                                            required
                                                            class="w-5 h-5 accent-green-600 cursor-pointer">

                                                        <span class="font-bold text-green-600">
                                                            Present
                                                        </span>

                                                    </label>

                                                    <!-- Absent -->
                                                    <label class="flex items-center gap-2 cursor-pointer">

                                                        <input
                                                            type="radio"
                                                            name="attendance[<?php echo $student_id; ?>]"
                                                            value="Absent"
                                                            <?php echo ($current_status == 'Absent') ? 'checked' : ''; ?>
                                                            required
                                                            class="w-5 h-5 accent-red-600 cursor-pointer">

                                                        <span class="font-bold text-red-600">
                                                            Absent
                                                        </span>

                                                    </label>

                                                </div>

                                            </td>

                                        </tr>

                                    <?php } ?>

                                <?php } else { ?>

                                    <tr>

                                        <td colspan="4" class="text-center py-8 text-slate-500">
                                            No Students Found!
                                        </td>

                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </div>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row justify-end gap-3 mt-7">

                    <button
                        type="reset"
                        class="px-8 py-3 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:bg-slate-100 transition">

                        Reset

                    </button>

                    <button
                        type="submit"
                        <?php echo ($total == 0) ? 'disabled' : ''; ?>
                        class="px-8 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-bold shadow-lg shadow-blue-200 transition">

                        Save Attendance

                    </button>

                </div>

            </form>

        </section>

        <!-- Saved Attendance Records -->
        <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-8">

            <!-- Header -->
            <div class="p-5 sm:p-7 border-b border-slate-200">

                <h2 class="text-2xl font-bold text-slate-800">
                    Attendance Records
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    View all saved student attendance records.
                </p>

            </div>

            <!-- Search -->
            <div class="p-5 sm:p-7">

                <form method="GET" action="index.php"
                    class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <div>

                        <label for="date"
                            class="block text-sm font-semibold text-slate-700 mb-2">

                            Search Attendance Date

                        </label>

                        <input
                            type="date"
                            name="date"
                            id="date"
                            value="<?php echo htmlspecialchars($show_date); ?>"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100">

                    </div>

                    <div class="flex items-end">

                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-xl transition">

                            Search Attendance

                        </button>

                    </div>

                </form>

            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 px-5 sm:px-7 pb-6">

                <div class="bg-blue-50 p-5 rounded-xl">

                    <p class="text-sm text-blue-700 font-semibold">
                        Total Attendance
                    </p>

                    <h3 class="text-2xl font-bold text-blue-800 mt-2">
                        <?php echo $attendance_total; ?>
                    </h3>

                </div>

                <div class="bg-green-50 p-5 rounded-xl">

                    <p class="text-sm text-green-700 font-semibold">
                        Present Students
                    </p>

                    <h3 class="text-2xl font-bold text-green-700 mt-2">
                        <?php echo $present_count; ?>
                    </h3>

                </div>

                <div class="bg-red-50 p-5 rounded-xl">

                    <p class="text-sm text-red-700 font-semibold">
                        Absent Students
                    </p>

                    <h3 class="text-2xl font-bold text-red-700 mt-2">
                        <?php echo $absent_count; ?>
                    </h3>

                </div>

            </div>

            <!-- Records Table -->
            <div class="overflow-x-auto">

                <table class="w-full min-w-[750px] text-left">

                    <thead class="bg-slate-50 border-y border-slate-200">

                        <tr class="text-sm text-slate-600">

                            <th class="px-6 py-4 font-bold">No.</th>

                            <th class="px-6 py-4 font-bold">Student ID</th>

                            <th class="px-6 py-4 font-bold">Student Name</th>

                            <th class="px-6 py-4 font-bold">Attendance Date</th>

                            <th class="px-6 py-4 font-bold">Status</th>

                            <th class="px-6 py-4 font-bold">Created At</th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100 text-sm">

                        <?php if ($attendance_total > 0) { ?>

                            <?php $i = 1; ?>

                            <?php foreach ($records as $row) { ?>

                                <tr class="hover:bg-slate-50 transition">

                                    <td class="px-6 py-5">
                                        <?php echo $i++; ?>
                                    </td>

                                    <td class="px-6 py-5 font-medium">
                                        <?php echo htmlspecialchars($row['student_id']); ?>
                                    </td>

                                    <td class="px-6 py-5 font-semibold text-slate-800">
                                        <?php echo htmlspecialchars($row['name']); ?>
                                    </td>

                                    <td class="px-6 py-5">
                                        <?php echo htmlspecialchars($row['attendance_date']); ?>
                                    </td>

                                    <td class="px-6 py-5">

                                        <?php if ($row['status'] == 'Present') { ?>

                                            <span class="bg-green-100 text-green-700 px-3 py-1.5 rounded-lg font-bold">
                                                Present
                                            </span>

                                        <?php } else { ?>

                                            <span class="bg-red-100 text-red-700 px-3 py-1.5 rounded-lg font-bold">
                                                Absent
                                            </span>

                                        <?php } ?>

                                    </td>

                                    <td class="px-6 py-5 text-slate-600">
                                        <?php echo htmlspecialchars($row['created_at']); ?>
                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>

                                <td colspan="6" class="text-center py-8 text-slate-500">

                                    No Attendance Records Found!

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

            <!-- Footer -->
            <div class="p-5 sm:p-6 border-t border-slate-200">

                <p class="text-sm text-slate-500">

                    Showing attendance for:

                    <span class="font-bold text-slate-800">
                        <?php echo htmlspecialchars($show_date); ?>
                    </span>

                </p>

            </div>

        </section>

        <!-- Back To Top -->
        <div class="text-right">

            <a href="#top"
                class="text-blue-600 hover:text-blue-800 font-semibold text-sm">

                Back to Top ↑

            </a>

        </div>

    </main>

</body>

</html>
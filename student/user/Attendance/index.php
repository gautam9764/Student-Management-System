
<?php

require_once __DIR__ . "/../../../config/db.php";

// Selected Date
$show_date = $_GET['date'] ?? '';

// Validate Date
if (!empty($show_date)) {

    $date_check = DateTime::createFromFormat('Y-m-d', $show_date);

    if (!$date_check || $date_check->format('Y-m-d') !== $show_date) {
        $show_date = '';
    }

}

// Fetch Attendance Records
if (!empty($show_date)) {

    $sql = "SELECT attendance.id,
                   attendance.student_id,
                   students.name,
                   attendance.attendance_date,
                   attendance.status,
                   attendance.created_at
            FROM attendance
            INNER JOIN students
            ON attendance.student_id = students.id
            WHERE attendance.attendance_date='$show_date'
            ORDER BY attendance.id DESC" ;

} else {

    $sql = "SELECT attendance.id,
                   attendance.student_id,
                   students.name,
                   attendance.attendance_date,
                   attendance.status,
                   attendance.created_at
            FROM attendance
            INNER JOIN students
            ON attendance.student_id = students.id
            ORDER BY attendance.id DESC";

}

$data = mysqli_query($conn, $sql);

if (!$data) {
    die("Attendance Error: " . mysqli_error($conn));
}

$total = mysqli_num_rows($data);

$records = [];

$present = 0;
$absent = 0;

// Fetch Attendance Data
while ($row = mysqli_fetch_assoc($data)) {

    $records[] = $row;

    if ($row['status'] == "Present") {

        $present++;

    } else {

        $absent++;

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Admin - Attendance</title>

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

        <!-- Attendance Records -->
        <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden mb-8">

            <!-- Header -->
            <div class="p-5 sm:p-7 border-b border-slate-200">

                <h2 class="text-2xl font-bold text-slate-800">
                    Attendance Records
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    View saved student attendance.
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

                <!-- Total Attendance -->
                <div class="bg-blue-50 p-5 rounded-xl">

                    <p class="text-sm text-blue-700 font-semibold">
                        Total Attendance
                    </p>

                    <h3 class="text-2xl font-bold text-blue-800 mt-2">

                        <?php echo $total; ?>

                    </h3>

                </div>

                <!-- Present Students -->
                <div class="bg-green-50 p-5 rounded-xl">

                    <p class="text-sm text-green-700 font-semibold">
                        Present Students
                    </p>

                    <h3 class="text-2xl font-bold text-green-700 mt-2">

                        <?php echo $present; ?>

                    </h3>

                </div>

                <!-- Absent Students -->
                <div class="bg-red-50 p-5 rounded-xl">

                    <p class="text-sm text-red-700 font-semibold">
                        Absent Students
                    </p>

                    <h3 class="text-2xl font-bold text-red-700 mt-2">

                        <?php echo $absent; ?>

                    </h3>

                </div>

            </div>

            <!-- Records Table -->
            <div class="overflow-x-auto">

                <table class="w-full min-w-[750px] text-left">

                    <thead class="bg-slate-50 border-y border-slate-200">

                        <tr class="text-sm text-slate-600">

                            <th class="px-6 py-4 font-bold">
                                No.
                            </th>

                            <th class="px-6 py-4 font-bold">
                                Student ID
                            </th>

                            <th class="px-6 py-4 font-bold">
                                Student Name
                            </th>

                            <th class="px-6 py-4 font-bold">
                                Attendance Date
                            </th>

                            <th class="px-6 py-4 font-bold">
                                Status
                            </th>

                            <th class="px-6 py-4 font-bold">
                                Created At
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100 text-sm">

                        <?php if ($total > 0) { ?>

                            <?php $i = 1; ?>

                            <?php foreach ($records as $row) { ?>

                                <tr class="hover:bg-slate-50 transition">

                                    <!-- No. -->
                                    <td class="px-6 py-5">
                                        <?php echo $i++; ?>
                                    </td>

                                    <!-- Student ID -->
                                    <td class="px-6 py-5 font-medium">
                                        <?php echo htmlspecialchars($row['student_id']); ?>
                                    </td>

                                    <!-- Student Name -->
                                    <td class="px-6 py-5 font-semibold">
                                        <?php echo htmlspecialchars($row['name']); ?>
                                    </td>

                                    <!-- Attendance Date -->
                                    <td class="px-6 py-5">
                                        <?php echo htmlspecialchars($row['attendance_date']); ?>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-5">

                                        <?php if ($row['status'] == "Present") { ?>

                                            <span class="bg-green-100 text-green-700 px-3 py-1.5 rounded-lg font-bold">

                                                Present

                                            </span>

                                        <?php } else { ?>

                                            <span class="bg-red-100 text-red-700 px-3 py-1.5 rounded-lg font-bold">

                                                Absent

                                            </span>

                                        <?php } ?>

                                    </td>

                                    <!-- Created At -->
                                    <td class="px-6 py-5 text-slate-600">

                                        <?php echo htmlspecialchars($row['created_at'] ?? ''); ?>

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

                        <?php

                        if (!empty($show_date)) {

                            echo htmlspecialchars($show_date);

                        } else {

                            echo "All Dates";

                        }

                        ?>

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

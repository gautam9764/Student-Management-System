
<?php
require_once __DIR__ . "/../../../config/db.php";


// HTML Security Function
function leave_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$message = "";
$error = "";

// --------------------------------
// 1. Fetch All Students
// --------------------------------

$students = mysqli_query(
    $conn,
    "SELECT id, name FROM students ORDER BY name ASC"
);

if (!$students) {
    die("Student Query Error: " . mysqli_error($conn));
}

// --------------------------------
// 2. Selected Student ID
// --------------------------------

$student_id = (int)($_POST['student_id'] ?? $_GET['student_id'] ?? 0);

// Default First Student Selection
if ($student_id <= 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {

    if (mysqli_num_rows($students) > 0) {

        $first_student = mysqli_fetch_assoc($students);

        $student_id = (int)$first_student['id'];
    }
}

// --------------------------------
// 3. Apply Leave
// --------------------------------

if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST['apply_leave'])
) {

    $student_id = (int)($_POST['student_id'] ?? 0);

    $leave_type = trim($_POST['leave_type'] ?? '');

    $from_date = $_POST['from_date'] ?? '';

    $to_date = $_POST['to_date'] ?? '';

    $reason = trim($_POST['reason'] ?? '');

    $valid_types = [
        'Sick Leave',
        'Personal Leave',
        'Emergency Leave',
        'Other'
    ];

    // Check Student Exists
    $check = mysqli_prepare(
        $conn,
        "SELECT id FROM students WHERE id = ?"
    );

    mysqli_stmt_bind_param($check, "i", $student_id);

    mysqli_stmt_execute($check);

    mysqli_stmt_store_result($check);

    $student_exists = mysqli_stmt_num_rows($check) > 0;

    mysqli_stmt_close($check);

    // Validate Dates
    $from_obj = DateTime::createFromFormat('!Y-m-d', $from_date);

    $to_obj = DateTime::createFromFormat('!Y-m-d', $to_date);

    $valid_from = $from_obj && $from_obj->format('Y-m-d') === $from_date;

    $valid_to = $to_obj && $to_obj->format('Y-m-d') === $to_date;

    // Validation
    if (!$student_exists) {

        $error = "Please select a valid student.";

    } elseif (!in_array($leave_type, $valid_types, true)) {

        $error = "Please select a valid leave type.";

    } elseif (
        !$valid_from ||
        !$valid_to ||
        $to_date < $from_date
    ) {

        $error = "Please enter valid leave dates.";

    } elseif ($reason === '') {

        $error = "Please enter leave reason.";

    } else {

        // Insert Leave
        $sql = "INSERT INTO leaves
                (student_id, leave_type, from_date, to_date, reason)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "issss",
            $student_id,
            $leave_type,
            $from_date,
            $to_date,
            $reason
        );

        if (mysqli_stmt_execute($stmt)) {

            mysqli_stmt_close($stmt);

            // Redirect after successful submission
            header(
                "Location: index.php?student_id=" .
                $student_id . "&success=1"
            );

            exit;

        } else {

            $error = "Unable to submit leave: " .
                     mysqli_stmt_error($stmt);

            mysqli_stmt_close($stmt);
        }
    }
}

// --------------------------------
// 4. Success Message
// --------------------------------

if (isset($_GET['success'])) {

    $message = "Leave application submitted successfully!";
}

// --------------------------------
// 5. Get Selected Student Name
// --------------------------------

$student_name = "";

if ($student_id > 0) {

    $name_stmt = mysqli_prepare(
        $conn,
        "SELECT name FROM students WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $name_stmt,
        "i",
        $student_id
    );

    mysqli_stmt_execute($name_stmt);

    mysqli_stmt_bind_result(
        $name_stmt,
        $student_name
    );

    mysqli_stmt_fetch($name_stmt);

    mysqli_stmt_close($name_stmt);
}

// --------------------------------
// 6. Fetch Leave History
// --------------------------------

$leaves = null;

if ($student_id > 0 && $student_name !== "") {

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM leaves
         WHERE student_id = ?
         ORDER BY id DESC"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $student_id
    );

    mysqli_stmt_execute($stmt);

    $leaves = mysqli_stmt_get_result($stmt);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Student - Leave Management</title>

</head>

<body class="min-h-screen bg-slate-100 text-slate-800">

<main class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">

    <!-- Header -->

    <header class="flex flex-wrap justify-between items-center gap-4 mb-8">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">
                Leave Management
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Student Panel / Leave
            </p>

        </div>

        <a href="../index.html"
           class="bg-slate-800 hover:bg-slate-700 text-white px-5 py-3 rounded-xl">

            Dashboard

        </a>

    </header>


    <!-- Success Message -->

    <?php if ($message): ?>

        <div class="bg-green-100 border border-green-200 text-green-700 p-4 rounded-xl mb-5">

            <?= leave_h($message) ?>

        </div>

    <?php endif; ?>


    <!-- Error Message -->

    <?php if ($error): ?>

        <div class="bg-red-100 border border-red-200 text-red-700 p-4 rounded-xl mb-5">

            <?= leave_h($error) ?>

        </div>

    <?php endif; ?>


    <!-- Apply Leave Section -->

    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm mb-8">

        <div class="p-5 sm:p-7 border-b border-slate-200">

            <h2 class="text-xl font-bold">
                Apply for Leave
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Submit your leave application.
            </p>

        </div>


        <!-- Leave Form -->

        <form method="POST" class="p-5 sm:p-7">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                <!-- Student Name -->

                <div>

                    <label class="block font-medium mb-2">
                        Student Name
                    </label>

                    <select
                        name="student_id"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-blue-600"
                    >

                        <option value="">
                            Select Student
                        </option>

                        <?php

                        mysqli_data_seek($students, 0);

                        while ($s = mysqli_fetch_assoc($students)):

                        ?>

                            <option
                                value="<?= (int)$s['id'] ?>"
                                <?= $student_id == $s['id'] ? 'selected' : '' ?>
                            >

                                <?= leave_h($s['name']) ?>

                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>


                <!-- Leave Type -->

                <div>

                    <label class="block font-medium mb-2">
                        Leave Type
                    </label>

                    <select
                        name="leave_type"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-blue-600"
                    >

                        <option value="">
                            Select Leave Type
                        </option>

                        <option value="Sick Leave">
                            Sick Leave
                        </option>

                        <option value="Personal Leave">
                            Personal Leave
                        </option>

                        <option value="Emergency Leave">
                            Emergency Leave
                        </option>

                        <option value="Other">
                            Other
                        </option>

                    </select>

                </div>


                <!-- From Date -->

                <div>

                    <label class="block font-medium mb-2">
                        From Date
                    </label>

                    <input
                        type="date"
                        name="from_date"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-blue-600"
                    >

                </div>


                <!-- To Date -->

                <div>

                    <label class="block font-medium mb-2">
                        To Date
                    </label>

                    <input
                        type="date"
                        name="to_date"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-blue-600"
                    >

                </div>


                <!-- Leave Reason -->

                <div class="md:col-span-2">

                    <label class="block font-medium mb-2">
                        Leave Reason
                    </label>

                    <textarea
                        name="reason"
                        rows="4"
                        required
                        placeholder="Enter your leave reason..."
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-blue-600"
                    ></textarea>

                </div>


            </div>


            <!-- Submit Button -->

            <button
                type="submit"
                name="apply_leave"
                class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-7 py-3 rounded-xl transition"
            >

                Submit Leave

            </button>

        </form>

    </section>


    <!-- Leave History Section -->

    <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">


        <!-- Heading -->

        <div class="p-5 sm:p-7 border-b border-slate-200">

            <h2 class="text-xl font-bold">
                My Leave History
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                View your leave applications and their status.
            </p>

        </div>


        <!-- Table -->

        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px] text-sm text-left">

                <!-- Table Header -->

                <thead class="bg-slate-800 text-white uppercase text-xs">

                    <tr>

                        <th class="px-5 py-4">No.</th>

                        <th class="px-5 py-4">Leave Type</th>

                        <th class="px-5 py-4">From Date</th>

                        <th class="px-5 py-4">To Date</th>

                        <th class="px-5 py-4">Reason</th>

                        <th class="px-5 py-4">Status</th>

                        <th class="px-5 py-4">Admin Remark</th>

                        <th class="px-5 py-4">Action</th>

                    </tr>

                </thead>


                <!-- Table Body -->

                <tbody class="divide-y divide-slate-200">


                    <?php if ($leaves && mysqli_num_rows($leaves) > 0): ?>

                        <?php $i = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($leaves)): ?>


                            <?php

                            $status_class = match($row['status']) {

                                'Approved' => 'bg-green-100 text-green-700',

                                'Rejected' => 'bg-red-100 text-red-700',

                                default => 'bg-yellow-100 text-yellow-700'

                            };

                            ?>


                            <tr class="hover:bg-slate-50">


                                <!-- Number -->

                                <td class="px-5 py-4">
                                    <?= $i++ ?>
                                </td>


                                <!-- Leave Type -->

                                <td class="px-5 py-4 font-medium">
                                    <?= leave_h($row['leave_type']) ?>
                                </td>


                                <!-- From Date -->

                                <td class="px-5 py-4">
                                    <?= leave_h($row['from_date']) ?>
                                </td>


                                <!-- To Date -->

                                <td class="px-5 py-4">
                                    <?= leave_h($row['to_date']) ?>
                                </td>


                                <!-- Reason -->

                                <td class="px-5 py-4 max-w-xs break-words">
                                    <?= leave_h($row['reason']) ?>
                                </td>


                                <!-- Status -->

                                <td class="px-5 py-4">

                                    <span class="px-3 py-1 rounded-full text-xs font-semibold <?= $status_class ?>">

                                        <?= leave_h($row['status']) ?>

                                    </span>

                                </td>


                                <!-- Admin Remark -->

                                <td class="px-5 py-4 max-w-xs break-words">

                                    <?= leave_h($row['admin_remark'] ?: '-') ?>

                                </td>


                                <!-- Action -->

                                <td class="px-5 py-4">

                                    <?php if ($row['status'] === 'Pending'): ?>

                                        <div class="flex gap-2">


                                            <!-- Edit -->

                                            <a
                                                href="edit.php?id=<?= (int)$row['id'] ?>&student_id=<?= $student_id ?>"
                                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg"
                                            >

                                                Edit

                                            </a>


                                            <!-- Delete -->

                                            <a
                                                href="delete.php?id=<?= (int)$row['id'] ?>&student_id=<?= $student_id ?>"
                                                onclick="return confirm('Are you sure you want to delete this leave?')"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg"
                                            >

                                                Delete

                                            </a>


                                        </div>

                                    <?php else: ?>

                                        <span class="text-slate-400">
                                            No Action
                                        </span>

                                    <?php endif; ?>

                                </td>


                            </tr>


                        <?php endwhile; ?>


                    <?php else: ?>


                        <!-- No Data -->

                        <tr>

                            <td colspan="8" class="text-center py-10 text-slate-500">

                                No leave applications found.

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

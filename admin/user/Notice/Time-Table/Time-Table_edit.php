
<?php
require_once __DIR__ . "/../../../config/db.php";


if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];

// Fetch Existing Data
$sql = "SELECT * FROM timetable WHERE id='$id'";
$data = mysqli_query($conn, $sql);

if (!$data || mysqli_num_rows($data) == 0) {
    die("Timetable Record Not Found!");
}

$row = mysqli_fetch_assoc($data);

// Update Data
if (isset($_POST['update'])) {

    $subject = trim($_POST['subject'] ?? "");
    $task = trim($_POST['task'] ?? "");
    $end_time = trim($_POST['end_time'] ?? "");

    if (empty($subject) || empty($task) || empty($end_time)) {
        $error = "All fields are required!";
    } else {

        $sql = "UPDATE timetable
                SET subject='$subject',
                    task='$task',
                    end_time='$end_time'
                WHERE id='$id'";

        $update = mysqli_query($conn, $sql);

        if ($update) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Update Failed: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Edit Time Table</title>
</head>

<body class="bg-slate-100 min-h-screen">

    <div class="max-w-3xl mx-auto px-4 py-10">

        <div class="bg-white rounded-2xl shadow-lg p-6 md:p-8">

            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-800">
                    Edit Time Table
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    Update your timetable details.
                </p>
            </div>

            <!-- Error Message -->
            <?php if (isset($error)) { ?>
                <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php } ?>

            <!-- Edit Form -->
            <form method="POST" class="space-y-5">

                <!-- Subject -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Subject
                    </label>

                    <input
                        type="text"
                        name="subject"
                        value="<?php echo htmlspecialchars($row['subject']); ?>"
                        placeholder="Enter Subject"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100">
                </div>

                <!-- Task -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        Task
                    </label>

                    <textarea
                        name="task"
                        rows="4"
                        placeholder="Enter Task"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100"><?php echo htmlspecialchars($row['task']); ?></textarea>
                </div>

                <!-- End Date -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        End Date
                    </label>

                    <input
                        type="date"
                        name="end_time"
                        value="<?php echo htmlspecialchars($row['end_time']); ?>"
                        required
                        class="w-full md:w-1/2 rounded-xl border border-slate-300 px-4 py-3 outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-100">
                </div>

                <!-- Buttons -->
                <div class="flex flex-wrap gap-3 pt-3">

                    <button
                        type="submit"
                        name="update"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-xl transition">
                        Update
                    </button>

                    <a
                        href="index.php"
                        class="bg-slate-500 hover:bg-slate-600 text-white font-semibold px-6 py-3 rounded-xl transition">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

        <!-- Footer -->
        <footer class="text-center text-sm text-slate-500 mt-8">
            © 2026 Student Management System. Designed with
            <a href="https://tailwindcss.com/"
                target="_blank"
                rel="noopener noreferrer"
                class="text-blue-600 hover:underline font-semibold">
                Tailwind CSS
            </a>
        </footer>

    </div>

</body>
</html>

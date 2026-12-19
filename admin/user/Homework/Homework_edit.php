<?php
require_once __DIR__ . "/../../../config/db.php";
require_once __DIR__ . "/../../includes/module_helpers.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit("Invalid homework ID.");
}
$subjects = module_subjects();
$days = module_days();
$stmt = mysqli_prepare($conn, "SELECT subject, end_day, subject_homework FROM homework WHERE id = ?");
if (!$stmt) {
    error_log("Unable to prepare homework lookup: " . mysqli_error($conn));
    http_response_code(500);
    exit("Unable to load homework right now.");
}
mysqli_stmt_bind_param($stmt, "i", $id);
if (!mysqli_stmt_execute($stmt)) {
    error_log("Unable to load homework: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    http_response_code(500);
    exit("Unable to load homework right now.");
}
$result = mysqli_stmt_get_result($stmt);
$entry = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
if (!$entry) {
    http_response_code(404);
    exit("Homework record not found.");
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subject = trim($_POST["subject"] ?? "");
    $endDay = trim($_POST["end_day"] ?? "");
    $details = trim($_POST["subject_homework"] ?? "");
    if (!in_array($subject, $subjects, true)
        || !in_array($endDay, $days, true)
        || $details === ""
        || strlen($details) > 60000) {
        $error = "Choose a subject and end-day, and enter homework details (up to 60,000 characters).";
    } else {
        $update = mysqli_prepare($conn, "UPDATE homework SET subject = ?, end_day = ?, subject_homework = ? WHERE id = ?");
        if (!$update) {
            error_log("Unable to prepare homework update: " . mysqli_error($conn));
            $error = "Unable to update homework right now.";
        } else {
            mysqli_stmt_bind_param($update, "sssi", $subject, $endDay, $details, $id);
            if (mysqli_stmt_execute($update)) {
                mysqli_stmt_close($update);
                header("Location: Homework.php?status=updated");
                exit;
            }
            error_log("Unable to update homework: " . mysqli_stmt_error($update));
            mysqli_stmt_close($update);
            $error = "Unable to update homework right now.";
        }
    }
    $entry["subject"] = $subject;
    $entry["end_day"] = $endDay;
    $entry["subject_homework"] = $details;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Edit Homework</title>
</head>
<body class="min-h-screen bg-slate-100">
    <main class="max-w-2xl mx-auto p-4 sm:p-8">
        <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
            <div class="mb-5 flex justify-between items-center">
                <h1 class="text-xl font-semibold">Edit Homework #<?= module_h($id) ?></h1>
                <a href="Homework.php" class="rounded-lg bg-slate-200 px-4 py-2">Back</a>
            </div>
            <?php if ($error !== "") { ?><p role="alert" class="mb-4 text-red-700"><?= module_h($error) ?></p><?php } ?>
            <form method="POST" class="space-y-4">
                <div>
                    <label for="subject" class="mb-2 block text-sm font-medium">Subject</label>
                    <select id="subject" name="subject" required class="w-full rounded-lg border border-slate-300 p-3">
                        <?php foreach ($subjects as $subjectOption) { ?>
                            <option value="<?= module_h($subjectOption) ?>" <?= $entry["subject"] === $subjectOption ? "selected" : "" ?>>
                                <?= module_h($subjectOption) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div>
                    <label for="end_day" class="mb-2 block text-sm font-medium">End-Day</label>
                    <select id="end_day" name="end_day" required class="w-full rounded-lg border border-slate-300 p-3">
                        <?php foreach ($days as $dayOption) { ?>
                            <option value="<?= module_h($dayOption) ?>" <?= $entry["end_day"] === $dayOption ? "selected" : "" ?>>
                                <?= module_h($dayOption) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div>
                    <label for="subject_homework" class="mb-2 block text-sm font-medium">Homework details</label>
                    <textarea id="subject_homework" name="subject_homework" required maxlength="60000" rows="7"
                              class="w-full rounded-lg border border-slate-300 p-3"><?= module_h($entry["subject_homework"]) ?></textarea>
                </div>
                <button class="rounded-lg bg-blue-600 px-5 py-3 font-medium text-white hover:bg-blue-700">Save Changes</button>
            </form>
        </section>
    </main>
</body>
</html>

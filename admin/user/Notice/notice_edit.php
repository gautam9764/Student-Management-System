<?php
require_once __DIR__ . "/../../../config/db.php";
require_once __DIR__ . "/notice_files.php";

$allowedCourses = ["HTML", "CSS", "JavaScript", "PHP"];
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit("Invalid notice ID.");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT title, description, course, pdf_file FROM notice WHERE id = ?"
);
if (!$stmt) {
    error_log("Unable to prepare notice lookup: " . mysqli_error($conn));
    http_response_code(500);
    exit("Unable to load the notice. Please try again.");
}
mysqli_stmt_bind_param($stmt, "i", $id);
if (!mysqli_stmt_execute($stmt)) {
    error_log("Unable to load notice: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    http_response_code(500);
    exit("Unable to load the notice. Please try again.");
}
$result = mysqli_stmt_get_result($stmt);
if (!$result) {
    error_log("Unable to read notice result: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    http_response_code(500);
    exit("Unable to load the notice. Please try again.");
}
$notice = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$notice) {
    http_response_code(404);
    exit("Notice not found.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $course = $_POST["course"] ?? "";

    $notice["title"] = $title;
    $notice["description"] = $description;
    $notice["course"] = $course;

    if ($title === "" || !in_array($course, $allowedCourses, true)) {
        $error = "A title and valid course are required.";
    } else {
        $pdfPath = $notice["pdf_file"];
        $newPdfPath = null;
        $uploadError = $_FILES["pdf_file"]["error"] ?? UPLOAD_ERR_NO_FILE;

        if ($uploadError !== UPLOAD_ERR_NO_FILE) {
            if ($uploadError !== UPLOAD_ERR_OK) {
                $error = "The new PDF could not be uploaded.";
            } else {
                $temporaryPath = $_FILES["pdf_file"]["tmp_name"];
                $fileInfo = new finfo(FILEINFO_MIME_TYPE);

                if ($fileInfo->file($temporaryPath) !== "application/pdf") {
                    $error = "Only PDF files are allowed.";
                } else {
                    $uploadDirectory = __DIR__ . "/uploads/notices";
                    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true)) {
                        error_log("Unable to create the notice upload directory.");
                        $error = "Unable to save the uploaded PDF. Please try again.";
                    } else {
                        $fileName = bin2hex(random_bytes(16)) . ".pdf";
                        $newPdfPath = "uploads/notices/" . $fileName;
                        $destination = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName;

                        if (move_uploaded_file($temporaryPath, $destination)) {
                            $pdfPath = $newPdfPath;
                        } else {
                            error_log("Unable to move replacement notice PDF.");
                            $error = "Unable to save the uploaded PDF. Please try again.";
                        }
                    }
                }
            }
        }

        if ($error === "") {
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE notice SET title = ?, description = ?, course = ?, pdf_file = ? WHERE id = ?"
            );
            if (!$stmt) {
                error_log("Unable to prepare notice update: " . mysqli_error($conn));
                if ($newPdfPath !== null) {
                    removeNoticePdf($newPdfPath);
                }
                http_response_code(500);
                exit("Unable to update the notice. Please try again.");
            }
            mysqli_stmt_bind_param($stmt, "ssssi", $title, $description, $course, $pdfPath, $id);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                if ($newPdfPath !== null) {
                    removeNoticePdf($notice["pdf_file"]);
                }
                header("Location: Notice.php");
                exit;
            }

            error_log("Unable to update notice: " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            if ($newPdfPath !== null) {
                removeNoticePdf($newPdfPath);
            }
            $error = "Unable to update the notice. Please try again.";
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
    <title>Edit Notice</title>
</head>
<body class="min-h-screen bg-slate-100">
    <main class="max-w-3xl mx-auto p-4 sm:p-6 lg:p-8">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 sm:p-6">
            <div class="flex justify-between items-center mb-5">
                <h1 class="text-xl font-semibold text-slate-800">Edit Notice</h1>
                <a href="Notice.php" class="px-4 py-2 bg-slate-200 rounded-lg hover:bg-slate-300">
                    Back
                </a>
            </div>

            <?php if ($error !== "") { ?>
                <p class="mb-4 text-red-700" role="alert"><?= htmlspecialchars($error) ?></p>
            <?php } ?>

            <form method="POST" enctype="multipart/form-data" class="space-y-5">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Notice Title</label>
                    <input id="title" type="text" name="title" maxlength="150" required
                           value="<?= htmlspecialchars($notice["title"]) ?>"
                           class="w-full border border-gray-300 rounded-lg p-3">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full border border-gray-300 rounded-lg p-3"><?= htmlspecialchars($notice["description"] ?? "") ?></textarea>
                </div>

                <div>
                    <label for="course" class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                    <select id="course" name="course" required class="w-full border border-gray-300 rounded-lg p-3">
                        <option value="">-- Select Course --</option>
                        <?php foreach ($allowedCourses as $courseOption) { ?>
                            <option value="<?= htmlspecialchars($courseOption) ?>"
                                <?= $notice["course"] === $courseOption ? "selected" : "" ?>>
                                <?= htmlspecialchars($courseOption) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current PDF</label>
                    <a href="<?= htmlspecialchars($notice["pdf_file"]) ?>" target="_blank"
                       rel="noopener noreferrer" class="text-blue-600 hover:underline">
                        View current PDF
                    </a>
                </div>

                <div>
                    <label for="pdf_file" class="block text-sm font-medium text-gray-700 mb-2">
                        Replace PDF (optional)
                    </label>
                    <input id="pdf_file" type="file" name="pdf_file" accept=".pdf,application/pdf"
                           class="w-full border border-gray-300 rounded-lg p-3 bg-gray-50">
                </div>

                <button type="submit"
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    Update Notice
                </button>
            </form>
        </div>
    </main>
</body>
</html>

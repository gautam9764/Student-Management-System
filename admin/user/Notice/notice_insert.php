
<?php
require_once __DIR__ . "/../../../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$title = trim($_POST["title"] ?? "");
$description = trim($_POST["description"] ?? "");
$course = trim($_POST["course"] ?? "");
$end_time = $_POST["end_time"] ?? "";

// Validate required fields
if ($title === "" || $course === "" || $end_time === "") {
    die("Please fill all required fields.");
}

// Validate PDF upload
if (
    !isset($_FILES["pdf_file"]) ||
    $_FILES["pdf_file"]["error"] !== UPLOAD_ERR_OK
) {
    die("Please upload a valid PDF file.");
}

$file = $_FILES["pdf_file"];

// Maximum file size: 5 MB
$maxSize = 5 * 1024 * 1024;

if ($file["size"] > $maxSize) {
    die("PDF file size must be less than 5 MB.");
}

// Check file extension
$extension = strtolower(
    pathinfo($file["name"], PATHINFO_EXTENSION)
);

if ($extension !== "pdf") {
    die("Only PDF files are allowed.");
}

// Verify actual MIME type
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($file["tmp_name"]);

if ($mimeType !== "application/pdf") {
    die("Invalid PDF file.");
}

// Create uploads folder if not exists
$uploadDir = __DIR__ . "/uploads/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Generate unique filename
$newFileName = bin2hex(random_bytes(16)) . ".pdf";

$uploadPath = $uploadDir . $newFileName;
$dbFilePath = "uploads/" . $newFileName;

// Move uploaded PDF
if (!move_uploaded_file($file["tmp_name"], $uploadPath)) {
    die("PDF upload failed.");
}

// Insert data into database
$sql = "INSERT INTO notice
        (title, description, course, pdf_file, end_time)
        VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    unlink($uploadPath);
    die("Database query preparation failed.");
}

mysqli_stmt_bind_param(
    $stmt,
    "sssss",
    $title,
    $description,
    $course,
    $dbFilePath,
    $end_time
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);

    header("Location: index.php");
    exit;
} else {
    unlink($uploadPath);
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);

    die("Notice insert failed: " . htmlspecialchars($error));
}
?>

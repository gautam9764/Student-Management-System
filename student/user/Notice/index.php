
<?php
require_once __DIR__ . "/../../../config/db.php";


// Fetch all notices
$sql = "SELECT * FROM notice ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Notice</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-[#f1f5fc] text-[#192840]">

    <div class="max-w-7xl mx-auto px-5 py-8">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">

            <div>
                <h1 class="text-3xl font-bold">Notice Board</h1>
                <p class="text-slate-500 mt-1">
                    View and download your college notices.
                </p>
            </div>

            <a href="../index.php"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg font-medium">
                Back to Dashboard
            </a>

        </div>

        <!-- Notice List -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">

            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold">All Notices</h2>

                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                    <?php echo mysqli_num_rows($result); ?> Notices
                </span>
            </div>

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                        <?php
                        $today = date("Y-m-d");
                        $isExpired = ($row["end_time"] < $today);

                        $pdfUrl = "../../admin/Notice/" . $row["pdf_file"];
                        ?>

                        <div class="border border-slate-200 rounded-xl p-5 hover:shadow-md transition">

                            <!-- Title -->
                            <div class="flex items-start gap-3 mb-4">

                                <div class="bg-red-100 text-red-600 p-3 rounded-lg">
                                    <span class="text-xl">PDF</span>
                                </div>

                                <div class="flex-1">
                                    <h3 class="font-bold text-lg">
                                        <?php echo htmlspecialchars($row["title"]); ?>
                                    </h3>

                                    <p class="text-sm text-slate-500">
                                        Notice ID: #<?php echo (int)$row["id"]; ?>
                                    </p>
                                </div>

                            </div>

                            <!-- Description -->
                            <p class="text-slate-600 text-sm mb-4">
                                <?php
                                echo nl2br(htmlspecialchars(
                                    $row["description"] ?? ""
                                ));
                                ?>
                            </p>

                            <!-- Course -->
                            <div class="mb-3">
                                <span class="text-sm text-slate-500">Course:</span>
                                <span class="font-semibold text-sm">
                                    <?php echo htmlspecialchars($row["course"]); ?>
                                </span>
                            </div>

                            <!-- End Date -->
                            <div class="mb-5">
                                <span class="text-sm text-slate-500">Last Date:</span>

                                <span class="font-semibold text-sm">
                                    <?php echo date("d-m-Y", strtotime($row["end_time"])); ?>
                                </span>

                                <?php if ($isExpired) { ?>
                                    <span class="ml-2 text-xs bg-red-100 text-red-700 px-2 py-1 rounded-full">
                                        Expired
                                    </span>
                                <?php } else { ?>
                                    <span class="ml-2 text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">
                                        Active
                                    </span>
                                <?php } ?>
                            </div>

                            <!-- PDF Buttons -->
                            <div class="flex gap-3">

                                <a href="<?php echo htmlspecialchars($pdfUrl); ?>"
                                   target="_blank"
                                   class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg text-sm font-semibold">
                                    View PDF
                                </a>

                                <a href="<?php echo htmlspecialchars($pdfUrl); ?>"
                                   download
                                   class="flex-1 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 py-2 rounded-lg text-sm font-semibold">
                                    Download
                                </a>

                            </div>

                        </div>

                    <?php } ?>

                </div>

            <?php } else { ?>

                <div class="text-center py-16">

                    <div class="text-5xl mb-4">📢</div>

                    <h3 class="text-xl font-bold text-slate-700">
                        No Notices Available
                    </h3>

                    <p class="text-slate-500 mt-2">
                        Currently there are no notices published by Admin.
                    </p>

                </div>

            <?php } ?>

        </div>

    </div>

</body>
</html>

<?php
function removeNoticePdf(string $relativePath): void
{
    $prefix = "uploads/notices/";
    if (strncmp($relativePath, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $fileName = substr($relativePath, strlen($prefix));
    if ($fileName === "" || basename($fileName) !== $fileName) {
        return;
    }

    $uploadDirectory = realpath(__DIR__ . "/uploads/notices");
    if ($uploadDirectory === false) {
        return;
    }

    $filePath = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName;
    if (is_file($filePath) && !unlink($filePath)) {
        error_log("Unable to remove notice PDF: " . $filePath);
    }
}

<?php
session_start();
require_once __DIR__ . "/../../config/db.php";

if (!isset($_SESSION['root_id'])) {
    header("Location: ../login/index.php");
    exit;
}

$result = mysqli_query($conn, "SELECT id, username, email FROM admins ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Root Dashboard - Admin Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100">
    <nav class="flex items-center justify-between bg-gray-900 p-5 text-white">
        <h1 class="text-xl font-bold">ROOT DASHBOARD</h1>
        <div>
            <span class="mr-5">Welcome, <?= htmlspecialchars($_SESSION['root_username']) ?></span>
            <a href="../logout.php" class="rounded-lg bg-red-600 px-4 py-2">Logout</a>
        </div>
    </nav>

    <div class="mx-auto max-w-6xl p-6">
        <div class="mb-8 rounded-xl bg-white p-6 shadow">
            <h2 class="mb-6 text-2xl font-bold">Add New Admin</h2>

            <?php if (isset($_GET['success'])): ?>
                <p class="mb-4 rounded bg-green-100 p-3 text-green-700">Admin registered successfully!</p>
            <?php endif; ?>
            <?php if (isset($_GET['deleted'])): ?>
                <p class="mb-4 rounded bg-green-100 p-3 text-green-700">Admin deleted successfully!</p>
            <?php endif; ?>
            <?php if (isset($_GET['updated'])): ?>
                <p class="mb-4 rounded bg-green-100 p-3 text-green-700">Admin updated successfully!</p>
            <?php endif; ?>
            <?php if (isset($_GET['error'])): ?>
                <p class="mb-4 rounded bg-red-100 p-3 text-red-700"><?= htmlspecialchars($_GET['error']) ?></p>
            <?php endif; ?>

            <form action="insert.php" method="POST">
                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label class="mb-2 block font-medium">Username</label>
                        <input type="text" name="username" required maxlength="50" class="w-full rounded-lg border p-3" placeholder="Enter username">
                    </div>
                    <div>
                        <label class="mb-2 block font-medium">Email</label>
                        <input type="email" name="email" required maxlength="100" class="w-full rounded-lg border p-3" placeholder="Enter email">
                    </div>
                    <div>
                        <label class="mb-2 block font-medium">Password</label>
                        <input type="password" name="password" required minlength="8" class="w-full rounded-lg border p-3" placeholder="Enter password">
                    </div>
                </div>
                <button type="submit" class="mt-5 rounded-lg bg-blue-600 px-6 py-3 text-white hover:bg-blue-700">+ Add Admin</button>
            </form>
        </div>

        <div class="rounded-xl bg-white p-6 shadow">
            <h2 class="mb-6 text-2xl font-bold">All Admins</h2>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-900 text-white">
                            <th class="border p-3">ID</th>
                            <th class="border p-3">Username</th>
                            <th class="border p-3">Email</th>
                            <th class="border p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="text-center hover:bg-gray-50">
                                <td class="border p-3"><?= (int) $row['id'] ?></td>
                                <td class="border p-3"><?= htmlspecialchars($row['username']) ?></td>
                                <td class="border p-3"><?= htmlspecialchars($row['email']) ?></td>
                                <td class="border p-3">
                                    <a href="edit.php?id=<?= (int) $row['id'] ?>" class="rounded bg-yellow-500 px-3 py-2 text-white">Edit</a>
                                    <form action="delete.php" method="POST" onsubmit="return confirm('Delete this admin?')" class="inline">
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                        <button type="submit" class="rounded bg-red-600 px-3 py-2 text-white">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="p-5 text-center text-gray-500">No Admin Found</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>

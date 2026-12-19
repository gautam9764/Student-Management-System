<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Admin Dashboard</title>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <main class="max-w-6xl mx-auto p-4 sm:p-8">
        <header class="mb-8">
            <p class="text-sm font-medium text-blue-700">Student Management System</p>
            <h1 class="mt-1 text-3xl font-bold">Admin Dashboard</h1>
            <p class="mt-2 text-slate-600">Manage homework and the weekly class timetable.</p>
        </header>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <a href="Homework.php" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:shadow-md">
                <h2 class="text-xl font-semibold">Homework Management</h2>
                <p class="mt-2 text-slate-600">Add, search, edit, and delete subject homework.</p>
            </a>
            <a href="Time-Table.php" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm hover:shadow-md">
                <h2 class="text-xl font-semibold">Time-Table Management</h2>
                <p class="mt-2 text-slate-600">Create, search, edit, copy, and delete class schedules.</p>
            </a>
        </div>
    </main>
</body>
</html>
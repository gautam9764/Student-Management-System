<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Root Login | Student Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-100">

    <?php if (isset($_GET['error'])): ?>
        <script>
            window.history.replaceState({}, document.title, window.location.pathname);
        </script>
    <?php endif; ?>

    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">

        <h1 class="text-3xl font-bold text-center text-gray-800">
            ROOT LOGIN
        </h1>

        <p class="text-center text-gray-500 mt-2 mb-6">
            Principal / Super Admin
        </p>

        <?php if (isset($_GET['error'])): ?>
            <p class="mb-4 rounded-lg bg-red-100 p-3 text-center text-red-700">
                Invalid username, email or password!
            </p>
        <?php endif; ?>

        <form action="insert.php" method="POST">

            <!-- Username -->
            <div class="mb-4">
                <label class="block mb-2 font-medium">Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Enter username"
                    required
                    class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block mb-2 font-medium">Email</label>
                <input
                    type="email"
                    name="email"
                    placeholder="Enter email address"
                    required
                    class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Password -->
            <div class="mb-6">
                <label class="block mb-2 font-medium">Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Enter password"
                    required
                    class="w-full border rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Login Button -->
            <button
                type="submit"
                name="login"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg">
                Login
            </button>

        </form>

    </div>

</body>
</html>
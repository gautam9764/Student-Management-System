<?php
    require_once __DIR__ . "/../../../config/db.php";

    $id = $_GET['id'];

    $sql = "SELECT * FROM students WHERE id='$id'";
    $data = mysqli_query($conn, $sql);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Edit Student</title>
</head>

<body class="min-h-screen bg-[#f3f6fb]">

    <header class="bg-white shadow-sm p-4">
        <div class="max-w-3xl mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold text-[#18243a]">
                Edit Student
            </h1>

            <a href="Home.php"
               class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                Back
            </a>
        </div>
    </header>

    <main class="max-w-3xl mx-auto p-4 sm:p-6">
<?php if(mysqli_num_rows($data) == 1){ ?>
    <?php while($row = mysqli_fetch_assoc($data)){ ?>
        <form method="POST"
              class="bg-white p-6 rounded-xl shadow-sm space-y-4">

            <!-- Name -->
            <div>
                <label class="block mb-1 font-medium">Name</label>
                <input type="hidden" name="id" value="<?php echo $row['id'] ?>">
                <input type="text" name="name"
                       value="<?= htmlspecialchars($row['name']) ?>"
                       required
                       class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <!-- Gender -->
            <div>
                <label class="block mb-1 font-medium">Gender</label>
                <select name="gender" required
                        class="w-full border border-gray-300 rounded-lg p-3">

                    <option value="Male"
                        <?= $row['gender'] === 'Male' ? 'selected' : '' ?>>
                        Male
                    </option>

                    <option value="Female"
                        <?= $row['gender'] === 'Female' ? 'selected' : '' ?>>
                        Female
                    </option>

                    <option value="Other"
                        <?= $row['gender'] === 'Other' ? 'selected' : '' ?>>
                        Other
                    </option>

                </select>
            </div>

            <!-- Email -->
            <div>
                <label class="block mb-1 font-medium">Email</label>
                <input type="email" name="email"
                       value="<?= htmlspecialchars($row['email']) ?>"
                       required
                       class="w-full border border-gray-300 rounded-lg p-3">
            </div>

            <!-- Phone -->
            <div>
                <label class="block mb-1 font-medium">Phone</label>
                <input type="text" name="phone"
                       value="<?= htmlspecialchars($row['phone']) ?>"
                       required
                       class="w-full border border-gray-300 rounded-lg p-3">
            </div>

            <!-- Course -->
            <div>
                <label class="block mb-1 font-medium">Course</label>
                <input type="text" name="course"
                       value="<?= htmlspecialchars($row['course']) ?>"
                       required
                       class="w-full border border-gray-300 rounded-lg p-3">
            </div>

            <!-- Submit -->
            <button type="submit"
                    class="w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-blue-700 transition">
                Update Student
            </button>

        </form>
    <?php } ?>
<?php } ?>
    </main>

</body>
</html>

<?php
$err = [];
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $id = trim($_POST["id"]);
        $name = trim($_POST["name"]);
        $gender = trim($_POST["gender"]);
        $email = trim($_POST["email"]);
        $phone = trim($_POST["phone"]);
        $course = trim($_POST["course"]);
        if(empty($name)){
            $err[] = "empty is name";
        }

        if(empty($gender)){
            $err[] = "empty is gender";
        }

        if(empty($email)){
            $err[] = "empty is email";
        }else if(!filter_var($email , FILTER_VALIDATE_EMAIL)){
            $err[] = "not valid email";
        }

        if(empty($phone)){
            $err[] = "empty is phone";
        }

        if(empty($err)){
            $sql = "UPDATE students SET name='$name' ,gender='$gender', email='$email',phone='$phone',course='$course' WHERE id='$id'";
            $data = mysqli_query($conn , $sql);
            if($data){
                echo "yes";
                header("Location: http://localhost/Student-Management-System/admin/user/Home.php");
            }else{
                echo "not";
            }
        }else{
            foreach($err as $errs){
                echo htmlspecialchars($errs). "<br>";
            }
        }


    }
?>
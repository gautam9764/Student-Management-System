
<?php
require_once __DIR__ . "/../../config/db.php";

$err = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $course = trim($_POST["course"]);

    // Username Validation
    if (empty($name)) {
        $err[] = "name is required!";
    }

    // Email Validation
    if (empty($email)) {
        $err[] = "Email is required!";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err[] = "Please enter a valid email!";
    }
    if (empty($phone)) {
        $err[] = "Phone number is required!";
    } else if (!preg_match("/^[0-9]{10}$/", $phone)) {
        $err[] = "Phone number must be exactly 10 digits!";
    }
    // course Validation
    if (empty($course)) {
        $err[] = "name is required!";
    }

    // Display Errors or Success
    if (empty($err)) {
        $sql = "SELECT * FROM students WHERE name='$name' AND email='$email' AND phone='$phone' AND course='$course' ";
        $data = mysqli_query($conn , $sql);
        if($data){
            header("Location: http://localhost/Student-Management-System/student/user/");
        }else{
            echo "not";
        }
    } else {
        foreach ($err as $errs) {
            echo htmlspecialchars($errs) . "<br>";
        }
    }
}
?>

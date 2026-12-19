
<?php
require_once __DIR__ . "/../../config/db.php";

$err = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $gender = trim($_POST["gender"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $course = trim($_POST["course"]);
    $city = trim($_POST["city"]);
    $address = trim($_POST["address"]);

    // Username Validation
    if (empty($name)) {
        $err[] = "name is required!";
    }
    // gender Validation
    if (empty($gender)) {
        $err[] = "Gender is required!";
    } else if (!in_array($gender, ["male", "female"])) {
        $err[] = "Please select a valid gender!";
    }

    // Email Validation
    if (empty($email)) {
        $err[] = "Email is required!";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err[] = "Please enter a valid email!";
    }
    if (empty($phone)) {
        $err[] = "Phone number is required!";
    } else if (strlen($phone) > 10) {
        $err[] = "Phone number must be exactly 10 digits!";
    }
    // course Validation
    if (empty($course)) {
        $err[] = "name is required!";
    }

    // $city Validation
    if (empty($city)) {
        $err[] = "city is required!";
    }

    // $address Validation
    if (empty($address)) {
        $err[] = "address is required!";
    }

    // Display Errors or Success
    if (empty($err)) {
        $sql = "INSERT INTO students(name,gender,email,phone,course , city , address) VALUES('$name','$gender','$email','$phone' , '$course' , '$city', '$address')";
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

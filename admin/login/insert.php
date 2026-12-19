
<?php

require_once __DIR__ . "/../../config/db.php";

$err = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    // Username Validation
    if (empty($username)) {
        $err[] = "Username is required!";
    }

    // Email Validation
    if (empty($email)) {
        $err[] = "Email is required!";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err[] = "Please enter a valid email!";
    }

    // Password Validation
    if (empty($password)) {
        $err[] = "Password is required!";
    }

    // Display Errors or Success
    if (empty($err)) {
        $sql = "INSERT INTO admins(username,email,password) VALUES('$username','$email','$password')";
        $data = mysqli_query($conn , $sql);
        if($data){
            echo "yes";
            echo "<a href='../index.html'>admin</a>";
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

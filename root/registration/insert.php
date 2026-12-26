<?php

require_once __DIR__ . "/../../config/db.php";

$err = [];

    if($_SERVER["REQUEST_METHOD"] == "POST")
        
        $username = trim($_POST["username"]);
        $email = trim($_POST["email"]);
        $password = trim($_POST["password"]);
        
        if(empty($username)){
            $err[]= "empty username";
        }

        if(empty($email)){
            $err[]= "empty email";
        }elseif(!filter_var($email , FILTER_VALIDATE_EMAIL)){
            $err[] = "not valid email";
        }

        if(empty($password)){
            $err[]= "empty password";
        }else if(strlen($password) > 4){
            $err[] = "password 4 ";
        }

        if(empty($err)){
            $sql = "INSERT INTO admins(username,email,password) VALUES('$username','$email','$password')";
            $data = mysqli_query($conn , $sql);
            if($data){
                // echo "yes";
                // echo "<a href='../user/index.'>admin</a>";
                header("Location: http://localhost/Student-Management-System/root/admin_user/");
            }else{
                echo "not";
            }
        }else{
            foreach($err as $errs){
                echo htmlspecialchars($errs). "<br>";
            }
        }
?>
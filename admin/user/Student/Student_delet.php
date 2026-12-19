<?php 
    require_once __DIR__ . "/../../../config/db.php";

    $id = $_GET["id"];

    $sql = "DELETE FROM students WHERE id='$id'";
    $data = mysqli_query($conn , $sql);

    if($data){
        echo "yes";
        header("Location: http://localhost/Student-Management-System/admin/user/Home.php");
        exit;
    }else{
        echo "not";
    }
?>
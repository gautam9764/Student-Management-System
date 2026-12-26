<?php 
    require_once __DIR__ . "/../../config/db.php";

    $id = $_GET["id"];

    $sql = "DELETE FROM admins WHERE id='$id'";
    $data = mysqli_query($conn , $sql);

    if($data){
        header("Location: http://localhost/Student-Management-System/root/admin_user/index.php");
        exit;
    }else{
        echo "not";
    }
?>
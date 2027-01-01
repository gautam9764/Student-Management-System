<?php
require_once __DIR__ . "/../../../config/db.php";


    $id = $_GET['id'];

    $sql = "DELETE FROM timetable WHERE id='$id' ";
    $data  = mysqli_query($conn , $sql);

    if($data){
        header("Location: index.php");
    }
?>
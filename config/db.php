<?php 
try {
    $conn = mysqli_connect("localhost","root","","blog_app_330");
    if(!$conn){
        header ("location:../views/maintenance.php");
        exit;
    }
} catch (\Throwable $th) {
    header ("location:../views/maintenance.php");
    exit;
}
<?php

include "../includes/config.php";

if(!isset($_SESSION['email'])){
    header("Location:../auth/login.php");
    exit();
}

if($_SESSION['role'] != 'admin'){
    echo"Access Denied";
    exit();
}

$id = $_GET['id'];

$sql = "DELETE FROM users 
        WHERE id = $id"; 
mysqli_query($conn, $sql);

header("Location:admin_users.php");
exit();
?>
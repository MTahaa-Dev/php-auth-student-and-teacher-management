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


if (isset($_POST['add_teacher'])) {

    $name    = $_POST['name'];
    $subject = $_POST['subject'];
    $age     = $_POST['age'];

    $imageName = $_FILES['image']['name'];
    $tmpName   = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmpName, "../assets/images/" . $imageName);

    $query = "INSERT INTO teachers (name, subject, age, image)
              VALUES ('$name', '$subject', '$age', '$imageName')";

    mysqli_query($conn, $query);

    echo "Teacher added successfully";
}






?>

<h2>Add Teacher</h2>

<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Teacher Name" required>
    <input type="text" name="subject" placeholder="Subject" required>
    <input type="number" name="age" placeholder="Age" required>
    <input type="file" name="image" required>

    <button type="submit" name="add_teacher">Add Teacher</button>
</form>

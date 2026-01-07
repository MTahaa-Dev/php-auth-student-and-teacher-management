<?php


include "../includes/config.php";

$query  = "SELECT * FROM teachers";
$result = mysqli_query($conn, $query);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teachers Lists</title>
    <style>
        .teacher-container{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}

.teacher-card{
    width:250px;
    background:#fff;
    border-radius:12px;
    padding:20px;
    box-shadow:0 10px 20px rgba(0,0,0,0.1);
    text-align:center;
}

.teacher-card img{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:50%;
    border:3px solid #667eea;
    margin-bottom:15px;
}

.teacher-card h3{
    margin-bottom:5px;
}

.teacher-card p{
    color:#555;
    margin:4px 0;
}

    </style>
</head>
<body>
    

<h2>Our Teachers</h2>

<div class="teacher-container">

<?php
while ($row = mysqli_fetch_assoc($result)) {
?>

    <div class="teacher-card">
        <img src="../assets/images/<?php echo $row['image']; ?>" alt="Teacher Image">
        <h3><?php echo $row['name']; ?></h3>
        <p><strong>Subject:</strong> <?php echo $row['subject']; ?></p>
        <p><strong>Age:</strong> <?php echo $row['age']; ?></p>
    </div>

<?php
}
?>

</div>





</body>
</html>



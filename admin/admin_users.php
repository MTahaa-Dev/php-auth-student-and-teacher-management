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

$sql = "SELECT id , email , password, role  FROM users";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User lists</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <h2>User lists</h2>  
  <table border = "1">
<tr>
    <th>ID</th>
    <th>Email</th>
    <th>password</th>
    <th>Role</th>
    <th>Action</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {

    echo "<tr>";

    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . $row['password'] . "</td>";
    echo "<td>" . $row['role'] . "</td>";

    echo "<td>
            <a class='btn btn-delete' 
               href='delete_user.php?id=" . $row['id'] . "' 
               onclick=\"return confirm('Are you sure you want to delete this user?')\">
               Delete
            </a>

            <a class='btn btn-edit' 
               href='update_user.php?id=" . $row['id'] . "'>
               Edit
            </a>
          </td>";

    echo "</tr>";
}
?>




  </table>
</body>
</html>

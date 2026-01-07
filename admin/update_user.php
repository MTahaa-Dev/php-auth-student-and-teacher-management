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

// SQL /////////////

$sql = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($conn, $sql); 
$user = mysqli_fetch_assoc($result);


if(isset($_POST['update'])){

    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = $_POST['password'];


if(!empty($password)){

    $hash_pass = password_hash($password , PASSWORD_DEFAULT);


    $update_query = "UPDATE users
                     SET email = '$email' , role = '$role' , password = '$hash_pass'
                     WHERE id = '$id'
                     ";
}else{

    // Password unchanged
        $update_query = "
            UPDATE users 
            SET email='$email', role='$role' 
            WHERE id=$id
        ";
}


mysqli_query($conn, $update_query);

    header("Location: admin_users.php");
    exit(); 

}
?>

<form method="post">

    Email:
    <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
    <br><br>

    Role:
    <select name="role">
        <option value="student" <?php if ($user['role'] == 'student') echo 'selected'; ?>>
            Student
        </option>
        <option value="admin" <?php if ($user['role'] == 'admin') echo 'selected'; ?>>
            Admin
        </option>
    </select>
    <br><br>

    New Password (optional):
    <input type="password" name="password" placeholder="Leave blank to keep old password">
    <br><br>

    <input type="submit" name="update" value="Update User">

</form>


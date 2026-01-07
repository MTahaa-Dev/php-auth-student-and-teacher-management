<h1>Dashboard</h1>
<p>Hello, <?php echo $_SESSION['email']; ?></p>
<?php



if($_SESSION['role'] == "admin")
    {
    echo "Hello Admin!". $_SESSION['email'];
    echo"You can manange users!";
}else{
    echo"Hello student!"." ". $_SESSION['email'];
    echo" You cannot do anything!";
    
}
?>
<br>
<?php if ($_SESSION['role'] == 'admin') { ?>
    <a href="admin/admin_users.php">View Users</a>
<?php } ?>
<br>
<a href="logout.php">Logout</a>
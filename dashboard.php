<?php


include "includes/config.php";

if(!isset($_SESSION['email'])){
    header("Location:auth/login.php");
    exit();
    
}
if($_SESSION['role']!= "admin") {
    echo"Welcome student"; 
}else{
    echo"Welcome Admin"; 
}









$totalUsers = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users")
)['total'];

/* total admins */
$totalAdmins = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='admin'")
)['total'];

/* total students */
$totalStudents = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='student'")
)['total'];











?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Dashboard</title>
    <style>
.cards{
    display:flex;
    gap:20px;
    margin-top:20px;
}
.card{
    background:#f4f6f8;
    padding:20px;
    width:200px;
    border-radius:8px;
    text-align:center;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}
.card h3{
    margin-bottom:10px;
}
.card p{
    font-size:22px;
    font-weight:bold;
}
</style>

</head>
<body>





<br><br><br><br><br>
<div class="container">
    <h2>Dashboard</h2>

    <p>Welcome <strong><?php echo $_SESSION['email']; ?></strong></p>
    <p>Your role: <strong><?php echo $_SESSION['role']; ?></strong></p>

<a href="admin/view_teachers.php">View Teachers</a><br>

<?php
// Sirf admin ko Add Teacher dikhe
if ($_SESSION['role'] == 'admin') {
?>
    <a href="admin/add_teacher.php">Add Teacher</a><br>
<?php
}
?>

    <?php if($_SESSION['role'] == 'admin'): ?>
        <a href="admin/admin_users.php">Manage Users</a><br><br>
    <?php endif; ?>

    <a href="logout.php">Logout</a>
</div>


<h2>Admin Dashboard</h2>

<div class="cards">
    <div class="card">
        <h3>Total Users</h3>
        <p><?php echo $totalUsers; ?></p>
    </div>

    <div class="card">
        <h3>Total Admins</h3>
        <p><?php echo $totalAdmins; ?></p>
    </div>

    <div class="card">
        <h3>Total Students</h3>
        <p><?php echo $totalStudents; ?></p>
    </div>
    <!-- View Teachers: sab dekh sakte hain -->


</div>














</body>
</html>
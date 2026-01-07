<?php

include "../includes/config.php";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

     $sql ="SELECT *from users
              WHERE email = '$email' ";
    $result = mysqli_query($conn,$sql);
 
 if(mysqli_num_rows($result) == 1){

    $user = mysqli_fetch_assoc($result);

    if(password_verify($password, $user['password'])){

    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];

    header("Location: ../dashboard.php");
    exit();

 }
 
 else{
    echo"Invalid password";
 }
} else{
    echo"Invalid Email";
 }

}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Login</title>
    <style>
        *{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#667eea,#764ba2);
}

/* form box */
.form-box{
    background:#fff;
    width:360px;
    padding:30px;
    border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    animation: slideUp 0.6s ease;
}

/* heading */
.form-box h2{
    text-align:center;
    margin-bottom:20px;
}

/* input fields */
.form-box input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:6px;
    outline:none;
    transition:0.3s;
}

.form-box input:focus{
    border-color:#667eea;
}

/* button */
.form-box button{
    width:100%;
    padding:12px;
    border:none;
    background:#667eea;
    color:white;
    font-size:16px;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
}

.form-box button:hover{
    background:#5a67d8;
}

/* links */
.form-box p{
    text-align:center;
    margin-top:15px;
}

.form-box a{
    color:#667eea;
    text-decoration:none;
    font-weight:500;
}

/* animation */
@keyframes slideUp{
    from{
        transform:translateY(30px);
        opacity:0;
    }
    to{
        transform:translateY(0);
        opacity:1;
    }
}

    </style>
</head>
<body>

<form method="post">

<div class="container">
    <h2>Login</h2>


    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <button type="submit" name="login">Login</button>
</form>
    <p style="text-align:center;">
        Don’t have an account?
        <a href="register.php">Register here</a>
    </p>


</div>



</body>
</html>
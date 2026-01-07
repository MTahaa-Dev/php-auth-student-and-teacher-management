<?php


include "../includes/config.php";


if(isset($_POST['register'])){
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "student";

$query = "INSERT INTO users (email ,password,role) VALUES ('$email','$password','$role')";

mysqli_query($conn , $query);
header("Location: login.php");
exit();

}
?>


<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Register</title>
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
    <h2>Register</h2>


<div class="container">
    <h2>Create Account</h2>

    <input type="email" name="email" placeholder="Email" required>
    <br><br>

    <input type="password" name="password" placeholder="Password" required>
    <br><br>

    <button type="submit" name="register">Register</button>
</form>

    <p style="text-align:center;">
        Already registered?
        <a href="login.php">Login</a>
    </p>
</div>












    

</body>
</html>
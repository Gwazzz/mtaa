<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - Mtaa</title>
<style>

body{
    font-family:Arial;
    background:#f5f5f5;
}

.container{
    width:400px;
    margin:50px auto;
    background:white;
    padding:25px;
    border-radius:10px;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
}

button{
    width:100%;
    padding:12px;
    background:#ff6600;
    color:white;
    border:none;
}

</style>
</head>
<body>

<div class="container">

<h2>Login</h2>

<form action="login-process.php" method="POST">

<input type="email"
name="email"
placeholder="Email Address"
required>

<input type="password"
name="password"
placeholder="Password"
required>

<button type="submit">
Login
</button>

</form>

</div>

</body>
</html>
<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Mtaa</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            background:#f5f5f5;
        }

        .container{
            width:400px;
            margin:50px auto;
            background:#fff;
            padding:25px;
            border-radius:10px;
            box-shadow:0 2px 8px rgba(0,0,0,.1);
        }

        input{
            width:100%;
            padding:12px;
            margin:10px 0;
            box-sizing:border-box;
        }

        button{
            width:100%;
            padding:12px;
            background:#ff6600;
            color:white;
            border:none;
            cursor:pointer;
        }
    </style>
</head>
<body>

<div class="container">

<h2>Create Account</h2>

<form action="register-process.php" method="POST">

<input type="text"
name="fullname"
placeholder="Full Name"
required>

<input type="email"
name="email"
placeholder="Email Address"
required>

<input type="text"
name="phone"
placeholder="Phone Number">

<input type="password"
name="password"
placeholder="Password"
required>

<input type="password"
name="confirm_password"
placeholder="Confirm Password"
required>

<button type="submit">
Register
</button>

</form>

</div>

</body>
</html>
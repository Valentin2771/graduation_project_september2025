<?php 
session_start();

if(!empty($_SESSION) && $_SESSION['authenticated']){
    header("location: user.php");
} 

require_once("backend/loginBackend.php");
?>

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Content Management System - Cursuri online</title>
        <link href="css/login-register-reset.css" rel="stylesheet">
    </head>
    <body>
        <div class="wrapper">
            <h1>Login Page</h1>

            <form method="POST">
                Username: <input type="text" placeholder="username" name="username" class="custom-input"> <br>
                <span class="error"><?php echo $usernameError; ?></span><br>

                Password: <input type="password" placeholder="password" name="password" class="custom-input"> <br>
                <span class="error"><?php echo $passwordError; ?></span><br>

                <input type="submit" name="submit" value="Login">

            </form><br>
            <a href="index.php" class="button-link">Home page</a>
        </div>

    </body>
</html>
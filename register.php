<?php 

session_start();

if(!empty($_SESSION) && $_SESSION['authenticated']){
    header("location: user.php");
} 

require_once("backend/registerBackend.php"); 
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
        <h1>Register page</h1>
        <div class="wrapper">
            <form method="POST">
                Username: <input type="text" placeholder="username" name="username" class="custom-input"> <br>
                <span class=""><?php echo $usernameError; ?></span><br>

                Password: <input type="password" placeholder="password" name="password" class="custom-input"> <br>
                <span class="error"><?php echo $passwordError; ?></span><br>

                Repeat password: <input type="password" placeholder="repeat password" name="retypePassword" class="custom-input"><br>
                <span class="error"><?php echo $retypePasswordError; ?></span><br>

                E-mail: <input type="email" name="email" placeholder="your email" required class="custom-input"><br><br>

                <input type="submit" id="submit" name="submit" value="Register"disabled><br><br>
                <input type="text" name="validation" id="validation" placeholder="Captcha" class="custom-input"><br><br>

            </form>
            <div id="captchaBackrgound">
                <canvas id="captcha"></canvas>
            </div>
            <span id="buttonVal">Validate</span>
            <a href="index.php" class="button-link">Home page</a>
        </div>
        <script src="js/captcha.js"></script>
    </body>
</html>
<?php session_start();

    if(empty($_SESSION) || $_SESSION['authenticated'] !== true){
        header("location: login.php");
    }

    require_once("backend/resetPasswordBackend.php"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content Management System - Cursuri online</title>
    <link href="css/login-register-reset.css" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
        <h1>Reset password page</h1>

        <form method="POST">
            Type your new password: <input type="password" name="newPassword" placeholder="New password" class="custom-input"><br>
            <span class="error"><?php echo $newPasswordError; ?></span><br>
            Confirm the new password: <input type="password" name="retypeNewPassword" placeholder="Retype the new password" class="custom-input"><br>
            <span class="error"><?php echo $retypeNewPasswordError; ?></span><br>
            <input type="submit" name="change" value="Change">
        </form><br>
        <a href="index.php" class="button-link">Home page</a>
    </div>

    

</body>
</html>
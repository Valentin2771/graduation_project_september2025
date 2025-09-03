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
        <h1>User's page</h1>
        <?php
            session_start();

            if(!empty($_SESSION) && $_SESSION['authenticated']){
                echo "<h2>Welcome, " . $_SESSION['username'] . "</h2>";
            } else {
                header("location: login.php");
            }

            if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'){
                echo "<a href='dashboard/add.php' class='button-link'>Add a course</a>";
            }

        ?>

        <a href="backend/logout.php" class="button-link">Logout</a>
        <a href="resetPassword.php" class="button-link">Reset password</a>
        <a href="index.php" class="button-link">Home page</a>
    </div>
    
</body>
</html>
<?php
require_once("../backend/config.php");
require_once("../backend/helper.php");

session_start();

if(empty($_SESSION) || !$_SESSION['authenticated'] || $_SESSION['role'] !== 'admin'){
     header('location: ../login.php');
}
else {
   echo "<span class='welcome-msg'>Welcome to Add posts page, ". $_SESSION['username'] . "!</span>";
}

require_once("backend/addBackend.php");
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content Management System - Cursuri online</title>
    <link href="../css/login-register-reset.css" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
        <h1>Add post</h1>

        <form method="POST" enctype="multipart/form-data">
            <label for="image">Image: </label><br>
            <input type="file" id="image" name="image"><br>
            <span class="error"><?php echo $imageError; ?></span><br>
            <label for="public">Is public: </label>
            <select name="public" id="public">
                <option value="0">No</option>
                <option value="1" selected>Yes</option>
            </select><br><br>
            <label for="title">Name: </label><br>
            <input type="text" name="title" id="title" class="custom-input" placeholder="Course name" value="<?php if(isset($title) && !empty($title)) echo $title; ?>"><br>
            <span class="error"><?php echo $titleError; ?></span><br>
            <label for="content">Content: </label><br>
            <textarea name="content" id="content" cols="120" rows="20"><?php if(isset($content) && !empty($content)) echo $content; ?></textarea><br>
            <span class="error"><?php echo $contentError; ?></span><br>

            <input type="submit" name="create" value="Create">

        </form><br>
        <a href="../index.php" class="button-link">Home page</a>
    </div>
    
</body>
</html>
    
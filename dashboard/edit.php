<?php
require_once("../backend/config.php");
require_once("../backend/helper.php");

session_start();

if(empty($_SESSION) || !$_SESSION['authenticated'] || $_SESSION['role'] !== 'admin'){
     header('location: ../login.php');
}
else {
    echo "<span class='welcome-msg'>Welcome to Edit posts page, ". $_SESSION['username'] . "!</span>";
}

require_once("backend/editBackend.php");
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
        <h1>Edit a post</h1>
        <img src="<?php echo $image; ?>" width=150 alt="post image" class='post-img'>
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" enctype="multipart/form-data">
            <label for="image">Image: </label><br>
            <input type="file" id="image" name="image"><br>
            <span class="error"><?php echo $imageError; ?></span><br>
            <label for="public">Is public: </label>
            <select name="public" id="public">
                <option value="0" <?php if($public == 0) echo 'selected'; ?>>No</option>
                <option value="1" <?php if($public == 1) echo 'selected'; ?>>Yes</option>
            </select><br><br>
            <label for="title">Name: </label><br>
            <input type="text" name="title" id="title" placeholder="Course name" value="<?php if(isset($title) && !empty($title)) echo $title; ?>" class="custom-input">
            <br>
            <span class="error"><?php echo $titleError; ?></span><br>
            <label for="content">Content: </label><br>
            <textarea name="content" id="content" cols="120" rows="20" id="content"><?php if(isset($content) && !empty($content)) echo $content; ?></textarea><br>
            <span class="error"><?php echo $contentError; ?></span><br>

            <input type="submit" name="edit" value="Edit">

        </form><br>
        <a href="../index.php" class="button-link">Home page</a>
    </div>
    
</body>
</html>
    
<?php
require_once("backend/postBackend.php");

?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed" rel="stylesheet">
    <link href="css/index-post.css" rel="stylesheet">
    <title>Content Management System - Cursuri online</title>
    <link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="shortcut icon" href="/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
    <link rel="manifest" href="/site.webmanifest" />
    </head>
<body>
    
    <header>
        <h1 class="blue" id="title"><a href="index.php">Content Management System - Cursuri online</a></h1>
        <nav>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
            <a href="index.php">Home</a>
        </nav>
        
    </header>
    <main>
        <h2 class="blue" id="title"><?php echo $title; ?></h2>
        <span class="fixed-button"><a href="#top">Top</a></span>
        <section class='single-post'>
            <div class='single-post-img' id="image">
                <img src="<?php echo './dashboard/' . $image; ?>" alt="post image">
            </div>
            <p class='author' id="author"><?php echo "Created by " . $author . " at " . $created_at . " and modified at " . $modified_at; ?></p> 
            <div id="content"><?php echo $content; ?></div>
            <?php if(isset($_SESSION['authenticated']) && $_SESSION['role'] == 'admin'){ ?>
                <button><a href="./dashboard/edit.php?postId=<?php echo $id; ?>">Edit</a></button><hr>
                <form method="POST" action='./dashboard/backend/deleteBackend.php'>
                    <input type="hidden" name="postId" value="<?php echo $id; ?>">
                    <input type="submit" name="delete" value="Delete" class="danger">
                </form>
            <?php  } ?>
            <hr>
        </section>
    </main>

    <footer>
        <section id="footer-content">
                <p>Contact <a href="mailto:valentin.iclozan27@gmail.com">via e-mail</a></p>
                <p>Acesta este un proiect de absolvire, care a avut în vedere respectarea condițiilor de copyright. Fotografiile utilizate sunt preluate din <a href="https://pixabay.com/" target="_blank">surse gratuite</a>. Întreg codul a fost scris, modificat și testat de <a href="https://adrian2771.github.io/studyproject/">Adrian Valentin Iclozan</a>, absolvent al Facultății de Matematică și Informatică, Universitatea București, promoția 2025.</p>
            </section>
        </footer>
    </footer>
    
</body>
</html>
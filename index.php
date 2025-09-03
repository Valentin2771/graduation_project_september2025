<?php require_once("backend/indexBackend.php");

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
        </nav>
        
    </header>

    <main>
        <span class="fixed-button"><a href="#top">Top</a></span>
        <h2 class="blue">Toate cursurile și tutorialele</h2>
        <?php for($i = 0; $i < count($posts); $i++) { ?>
            <section class="one-third">
                <h3 class="blue"><a href="<?php echo 'post.php?id='. $posts[$i]['id']; ?>"><?php echo $posts[$i]['post_title']; ?></a></h3>
            
                <div class="post-img"><img src="<?php echo 'dashboard\\' . $posts[$i]['image']; ?>" alt="post image"></div>

                <p><?php echo mb_strimwidth($posts[$i]['post_content'], 0, 150, "..."); ?></p>

                <p class="author"><?php echo 'Created by ' . $posts[$i]['username'] . " at " . $posts[$i]['created_at']; ?></p>
            
                <a href="<?php echo 'post.php?id='. $posts[$i]['id']; ?>">Read more</a>

               
            </section>

             <?php if(($i + 1)%3 === 0) echo "<div class='clearfix'></div>"; ?>
        <?php } ?>
        
        <?php if(count($posts)%3 !== 0) echo "<div class='clearfix'></div>"; ?>
        
        <p id="pagination">
            <a href="index.php?page=<?php echo ($pageNumber - 1); ?>">
                <button <?php if(($pageNumber - 1) <= 0) echo 'disabled'; ?>>Previous</button>
            </a>
            <a href="index.php?page=<?php echo ($pageNumber + 1); ?>">
                <button>Next</button>
            </a>
        </p>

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
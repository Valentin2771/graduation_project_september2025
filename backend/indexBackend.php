<?php

require_once('config.php');

$postPerPage = 6;
$pageNumber = 1;
$posts = [];

if(isset($_GET['page']) && is_numeric($_GET['page'])){
    $pageNumber = $_GET['page'];
}

$offset = $pageNumber * $postPerPage - $postPerPage;

session_start();

if(isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true){
    $allPosts = "";
} else {
    $allPosts = "WHERE posts.public = 1";
}

$query = "SELECT posts.id, posts.post_title, posts.post_content, posts.image, posts.created_at, posts.modified_at, users.username
          FROM posts 
          INNER JOIN users
          ON posts.author_id = users.id " . $allPosts . "
          ORDER BY posts.id DESC
          LIMIT :postPerPage
          OFFSET :offset"; 

try{
    $stmt = @$connect->prepare($query);
    $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
    $stmt->bindParam(":postPerPage", $postPerPage, PDO::PARAM_INT);
    $stmt->execute();
    $posts = $stmt->fetchAll();

    if(!$posts){
        //header('location: index.php');
        //die;
    }
} catch(Error $e){
    echo "Unexpected error! ";
}
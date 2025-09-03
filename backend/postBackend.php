<?php 
require_once("config.php");

$title = $content = $image = $public = $author = $created_at = $modified_at = "";

if(isset($_GET['id']) && is_numeric($_GET['id'])){ 

    $id = intval($_GET['id']);
    $query = "SELECT posts.post_title, posts.post_content, posts.image, posts.public, posts.created_at, posts.modified_at, users.username
              FROM posts
              INNER JOIN users
              ON posts.author_id = users.id
              WHERE posts.id = :id";
    try{

        $stmt = $connect->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        $post = $stmt->fetch();

        session_start();
        

        if(!$post) {
            header('location: index.php');
            die;
        }

        if($post['public'] == 0 && !$_SESSION['authenticated']){
            header('location: index.php');
            die;
        }

        $title = $post['post_title'];
        $content = $post['post_content'];
        $image = $post['image'];
        $public = $post['public'];
        $author = $post['username'];
        $created_at = $post['created_at'];
        $modified_at = $post['modified_at'];


    } catch(Error $e){
        echo "Unexpected error! ";
    }
} else {
    header('location: index.php');
    die;
}
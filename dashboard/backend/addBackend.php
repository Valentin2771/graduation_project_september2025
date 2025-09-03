<?php

$title = $content = $public = $image = "";
$titleError = $contentError = $imageError = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image = $_FILES['image'] ?? null;
    $public = $_POST['public'];

    if(empty($title)){
        $titleError = "A title must be provided!";
    } else if(strlen($title) > 255){
        $titleError = "Title must be up to 255 characters long!";
    }

    if(empty($content)){
        $contentError = "Content couldn't be left empty!";
    }

    if(empty($image['name'])){
        $imageError = "An image must be provided!";
    }

    
    if(empty($titleError) && empty($contentError) && empty($imageError)){

        if(!is_dir("img")){
            mkdir('img');
        }

        $destination_folder = 'img\\' . unique_name();
        mkdir($destination_folder);
        $destination = $destination_folder . '\\' . $image['name'];
        move_uploaded_file($image['tmp_name'], $destination);
    

        $query = "INSERT into posts (post_title, post_content, image, author_id, public) values(:post_title, :post_content, :image, :author_id, :public)";

        try{
            $stmt = $connect->prepare($query);
            $stmt->bindParam(":post_title", $title);
            $stmt->bindParam(":post_content", $content);
            $stmt->bindParam(":image", $destination);
            $stmt->bindParam(":author_id", $_SESSION['id']);
            $stmt->bindParam(":public", $public);

            $stmt->execute();

            header('location: add.php');

        }catch(Error $e){
            echo "Unexpected error! ";
            // echo '<br>', $e->getMessage();
            die;
        }
    }   
}
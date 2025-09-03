<?php

$title = $content = $public = $image = $id = "";
$titleError = $contentError = $imageError = "";

if(isset($_GET['postId']) && is_numeric($_GET['postId'])){
    $id = intval($_GET['postId']);
    $query = "SELECT post_title, post_content, public, image FROM posts WHERE id = :id";
    try{
        $stmt = $connect->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        $post = $stmt->fetch();
        if($post == false){
            header('location: add.php');
            die;
        }

        $title = $post['post_title'];
        $content = $post['post_content'];
        $image = $post['image'];
        $public = $post['public'];

    } catch (Error $e){
        echo "Unexpected error! ";
        die;
    }
} else {
    header('location: add.php');
    die;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = $_POST['title'];
    $content = $_POST['content'];
    $public = $_POST['public'];
	$new_image = $_FILES['image'] ?? null;
	
	if($new_image['name']){
        unlink($image);
		$component = explode('\\', $image);
        $old_dir = $component[0] . '\\' . $component[1];
        rmdir($old_dir);

        $destination_folder = 'img\\' . unique_name();
        mkdir($destination_folder);
        $destination = $destination_folder . '\\' . $new_image['name'];
        move_uploaded_file($new_image['tmp_name'], $destination);
        $image = $destination;
	}

    if(empty($title)){
        $titleError = "A title must be provided!";
    } else if(strlen($title) > 255){
        $titleError = "Title must be up to 255 characters long!";
    }

    if(empty($content)){
        $contentError = "Content couldn't be left empty!";
    }

    if(empty($titleError) && empty($contentError)){
        $query = "UPDATE posts SET post_title = :post_title, post_content = :post_content, image = :image, public = :public WHERE id = :id";
        try{
            $stmt = $connect->prepare($query);
            $stmt->bindParam(":post_title", $title);
            $stmt->bindParam(":post_content", $content);
            $stmt->bindParam(":image", $image);
            $stmt->bindParam(":public", $public);
            $stmt->bindParam(":id", $id);
            $stmt->execute();

            header("location: ../post.php?id=" . $id);
            die;

        }catch (Error $e){
            echo "Unexpected error! ";
        }
    }

        
}
<?php
require_once("../../backend/config.php");
session_start();

if(isset($_SESSION['authenticated']) && $_SESSION['role'] === 'admin'){
    if(isset($_POST['postId']) && is_numeric($_POST['postId'])){
        $postId = intval($_POST['postId']);
        $query = 'DELETE FROM postS WHERE posts.id = :id';
        $stmt = $connect->prepare($query);
        $stmt->bindParam(":id", $postId);
        try{
            $stmt->execute();
            header('location: ../../index.php');
        } catch(Error $e){
            echo "Unexpected error! ";
        }
    }
}
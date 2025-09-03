<?php

require_once("config.php");
require_once("helper.php");

$newPassword = "";
$newPasswordError = "";
$retypeNewPassword = "";
$retypeNewPasswordError = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
	
	$newPassword = trim($_POST['newPassword']);
	$retypeNewPassword = trim($_POST['retypeNewPassword']);
	
	if(empty($newPassword)){
		$newPasswordError = "The new password can't be empty!";
	} else if($newPassword < 8){
		$newPasswordError = "The new password must be at least 8 characters long!";
	}
	
	if(empty($retypeNewPassword)){
		$retypeNewPasswordError = "The new password can't be empty!";
	} else if($retypeNewPassword < 8){
		$retypeNewPasswordError = "The new password must be at least 8 characters long!";
	}
	
	if($newPassword !== $retypeNewPassword){
		$retypeNewPasswordError = "Password doesn't match!";
	}
	
	if(empty($newPasswordError) && empty($retypeNewPasswordError)){
		$query = "UPDATE users set password = :password WHERE id = :id";
		try{
			$stmt = @$connect->prepare($query);
			$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
			$stmt->bindParam(":password", $hashedPassword);
			$stmt->bindParam(":id", $_SESSION['id']);
			$stmt->execute();
			header('location: ./user.php');
			die;
		}catch(Error $e){
			echo "Unexpected error! ";
		}
	}
}
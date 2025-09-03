<?php
require_once("config.php");
require_once("helper.php");

$username = "";
$password = "";
$email = "";
$retypePassword = "";
$usernameError = "";
$passwordError = "";
$retypePasswordError = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = sanitize($_POST['username']);
    $password = trim($_POST['password']);
    $retypePassword = trim($_POST['retypePassword']);
    $email = sanitize($_POST['email']);

    if(empty($username)){
        $usernameError = "Username cannot be left empty!";
    } else {
        $query = "SELECT id FROM users WHERE username = :username";
        $stmt = $connect->prepare($query);
        $stmt->bindParam(":username", $username);

        if($stmt->execute()){
            if($stmt->rowCount() == 1){
                $usernameError = "Username already taken!";
                $username = "";
            }
        } else {
            $usernameError = "Unexpected error type!";
            $username = "";
        }
        $stmt = null;
    }

    if(empty($password)){
        $passwordError = "Password cannot be left empty!";
    } else if($password !== $retypePassword){
        $retypePasswordError = "Retyped password doesn't match!";
        $password = $retypePassword = "";
    } else if(strlen(($password) < 8)){
        $passwordError = "Password must be at least 8 characters long!";
         $password = $retypePassword = "";
    }

    // We proceed only if the validation succeeds

    if(empty($usernameError) && empty($passwordErrorpasswordE) && empty($retypePasswordError)){

        $query = "INSERT INTO users (username, password, email) VALUES (:username, :password, :email)";
        try{
            $stmt = @$connect->prepare($query);
            $hashedPwd = password_hash($password, PASSWORD_DEFAULT);
            $stmt->bindParam(":username", $username);
            $stmt->bindParam(":password", $hashedPwd);
            $stmt->bindParam(":email", $email);
            if($stmt->execute()){
                header("location: login.php");
            } else {
                echo "Unexpected error type!";
            }
            $stmt = null;
        } catch(Error $e){
            echo "Unexpected error! ";
        }
    }
} else {
    // header("location: /../login.php");
}

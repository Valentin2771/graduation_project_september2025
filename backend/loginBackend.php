<?php
require_once("config.php");
require_once("helper.php");

$username = "";
$password = "";
$usernameError = "";
$passwordError = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = sanitize($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($username)){
        $usernameError = "Username can't be empty!";
    }

    if(empty($password)){
        $passwordError = "Password can't be empty!";
    }

    if(empty($usernameError) && empty($passwordError)){

        $query = "SELECT id, username, role, password FROM users where username = :username";

        try{
            $stmt = @$connect->prepare($query);
            $stmt->bindParam(":username", $username);
            $stmt->execute();

            if($stmt->rowCount() != 1){
            $usernameError = "No such user!";
            $username = "";
            $password = "";
            } else {
                $user = $stmt->fetch(); // just one record retrieved from DB
                if(password_verify($password, $user['password'])){
                    // session_start();
                    $_SESSION['authenticated'] = true;
                    $_SESSION['id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    header("location: ./user.php");
                } else {
                    $passwordError = "Wrong password!";
                    $username = "";
                    $password = "";
                }
            }
            $stmt = null;

        } catch(Error $e){
            echo "Unexpected error! ";
        }
    }
} else {
    // header("location: /../login.php");
}
<?php

$servername = "localhost";
$dbname = "cms_db_repo";
$username = ""; // must be set to a certain value on each local machine
$password = ""; // must be set to a certain value on each local machine

try{
	$connect = new PDO("mysql: host=$servername; dbname=$dbname; port=3306; charset=utf8mb4", $username, $password);
	$connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	// echo "Successfully connected";
} catch (PDOException $e){
	echo "Failed to connect to the database! ";
	// echo $e->getMessage();
}
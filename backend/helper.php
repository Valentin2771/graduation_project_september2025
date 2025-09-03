<?php
// Sanitizes a string

function sanitize($myString){
    return htmlspecialchars(stripslashes(trim($myString)));
}

// Returns an unique name based on time() function

function unique_name(){
	$my_long_str = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	$name = '';
	for($i = 0; $i < 10; $i++){
		$name .= $my_long_str[rand(0, 51)];
	}
	$name .= time();
	return $name;
}
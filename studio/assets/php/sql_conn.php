<?php
	if($_SERVER['HTTP_HOST'] == 'localhost'){
		$host = 'localhost';
		$username = 'root';
		$password = '';
		$dbname = 'hdm_news';
	}else{	
		$host = 'localhost';
		$username = '';
		$password = '';
		$dbname = '';
	}
	$mysqli = new mysqli($host, $username, $password, $dbname);

	// Check connection
	if ($mysqli -> connect_errno) {
		echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
		exit();
	}else{
		//echo "Connected Successfully";
	}

	$con = mysqli_connect($host, $username, $password, $dbname);
	if (mysqli_connect_errno())
	{
		echo "Failed to connect to MySQL: " . mysqli_connect_error();
		exit();
	}
	session_start();
	

	$title = 'HDM News';
	$logo_text = 'hdm_news';

    $p_name = 'HDM News';
	$logo = 'hdm_logo.jpeg'; 
	$ico = 'hdm_logo.jpeg'; 
	

	//Social Media
	$socials = [
		"twitter" => '',
		"facebook" => 'https://www.facebook.com/profile.php?id=100063862040370',
		"instagram" => '',
		"google_plus" => '',
		"linkedin" => '',
	];

		 
?>

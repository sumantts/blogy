<?php	
	include 'studio/assets/php/sql_conn.php';

	if(isset($_GET["p"])){
		$p = $_GET["p"];
	}else{
		$p = '';
	}

	include 'common/header.php';

	include 'common/nav.php';

	switch($p){
		case 'home':
        $title = "Home";
		include('pages/home.php');
		break;
		

		case 'contact':
        $title = "contact";
		include('pages/contact.php');
		break;

		default:
		include('pages/home.php');
	}

	include 'common/footer.php';

?>
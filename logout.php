<?php
//session_start();
	// unset($_SESSION["uname"]);
	// unset($_SESSION['adm_id']);
	// //unset($_SESSION['name']);
	// session_destroy();
	session_start();
session_unset();
session_destroy();
	header("Location: ../login.php");
	exit;


?>
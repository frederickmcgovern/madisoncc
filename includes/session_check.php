<?php
	# Start session if not started already
	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
	
	# Changed to _DIR_ as having issues with reference paths
	require_once(__DIR__ . "/../config/DB_Connection.php");
	
	// Prevent access if not logged in
	if (! isset($_SESSION['user_id'])) {
		echo "<p class='error-message'>Access denied. You must log in first to gain access.</p>";
		exit;
	} else {
		$username = $_SESSION['username'];
		$role = $_SESSION['role'];
	}
?>

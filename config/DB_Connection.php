<?php
	try {
		$dbc = @mysqli_connect("localhost", "root", "", "madisoncc");

		if (!$dbc) {
			throw new Exception("Unable to connect to the database: " . mysqli_connect_error());
		}
	} catch (Exception $e) {
		$error_message = $e->getMessage();
		echo "<p>Error message: $error_message</p>";
	}
?>


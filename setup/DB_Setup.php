<?php
	try {
		$dbc = @mysqli_connect("localhost", "root", "");
		
		if (!$dbc) {
			throw new Exception("Unable to connect to the database: " . mysqli_connect_error());
			
		}
		
		// Drop the database if it exists. Ensures all content is replaced
		$drop_db_sql = "DROP DATABASE IF EXISTS madisoncc";
		if (!mysqli_query($dbc, $drop_db_sql)) {
			throw new Exception("Database drop failed: " . mysqli_error($dbc));
		} else {
			echo "<p>Database 'madisoncc' dropped if it existed.</p>";
		}

		// Create the database that we are using
		$create_db_sql = "CREATE DATABASE IF NOT EXISTS madisoncc";
		if (!mysqli_query($dbc, $create_db_sql)) {
			throw new Exception("Database creation failed: " . mysqli_error($dbc));
		} else {
			echo "<p>Database 'madisoncc' created or already exists.</p>";
		}
		
		// Select database that we just created
		mysqli_select_db($dbc, 'madisoncc');

		// Create an array listing all our SQL setup scripts
		$sql_files = ['create_tables.sql', 'create_views.sql', 'initial_data_loads.sql'];
		foreach ($sql_files as $file) {
			$path = __DIR__ . '/' . $file;
			$sql= file_get_contents($path);
			
			if (!$sql) {
				throw new Exception("Unable to read the provided file: $file");
			}
		
			// As each statement in the file ends in a semicolon split on that field
			$sql_array = explode(';', $sql);
			
			// Execute every SQL statement in the file being processed
			foreach ($sql_array as $sql_stmt) {
				$sql_stmt = trim($sql_stmt);

				if (!empty($sql_stmt)) {
					if (!mysqli_query($dbc, $sql_stmt)) {
						throw new Exception("Error in '$file': " . mysqli_error($dbc));
					}
				}
			}
			echo "<p>Successfully executed all SQL statements in: $file</p>";
		}
		
		// Close the database connection
		mysqli_close($dbc);
		
	} catch (Exception $e) {
		$error_message = $e->getMessage();
		echo "<p>Error message: $error_message </p>";
	}
?>

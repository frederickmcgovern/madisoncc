<?php
	// Include database connection
	require_once(__DIR__ . '/../../../config/DB_Connection.php');
?>
<!DOCTYPE html>
<html lang="en">
<script>
	function closeTab(){
		window.close();
	}
</script>
<head>
	<meta charset="UTF-8">
	<title>Book Mobile Schedule</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
	<!-- Header -->
	<?php
		$contactCategory = 'Library';
		$pageTitle = "Madison Public Library";
		$pageHeading = "Madison Public Library";
		include_once(__DIR__ . '/../../../includes/header.php');
	?>
	<div class='view-data-container'>
		<?php

			$query = "SELECT name, description, date, time, location FROM events where category = 'Library' and name = 'Book Mobile' and date >= CURDATE()";
			$result = mysqli_query($dbc, $query);

			echo "<div class='view-form'><table class='data-table'><tr>";
			//echo "<table border='1' cellpadding='5' cellspacing='0'><tr>";

			// Print out the column headers
			while ($fieldinfo = mysqli_fetch_field($result)) {
				echo "<th>" . htmlspecialchars($fieldinfo->name) . "</th>";
			}
			echo "</tr>";
			
			if (mysqli_num_rows($result) > 0) {
				while ($row = mysqli_fetch_assoc($result)) {
					echo "<tr>";
					foreach ($row as $cell) {
						echo "<td>" . htmlspecialchars($cell) . "</td>";
					}
					echo "</tr>";
				}
			} 
			else {
				echo "<tr><td colspan='100%' class='error-message'>No records found.</td></tr>";
			}

			echo "</table></div>";
		?>
		<div class="button-row">
			<a href="/madisoncc/modules/library/library-home.php" class="button-link" onclick="closeTab()">Close</a>
		</div>
		<!-- Footer -->
		<?php
			$contactCategory = 'Library';
			include_once(__DIR__ . '/../../../includes/footer.php');
		?>
	</div>
</body>
</html>
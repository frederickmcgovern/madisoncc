<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../includes/session_check.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Data</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
	<div class='view-data-container'>
		<?php
			if (!isset($_GET['view_name'])) {
				echo "<p style='color:red;'>Invalid view selected.</p>";
				exit;
			}

			$view = $_GET['view_name'];

			$query = "SELECT * FROM $view";
			$result = mysqli_query($dbc, $query);

			echo "<div class='view-form'><table class='data-table'><tr>";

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
				echo "<tr><td colspan='100%' class='error-message'>No records found in the selected view.</td></tr>";
			}

			echo "</table></div>";

			mysqli_close($dbc);
		?>
		
		<div class="button-row">
			<a href="../view/form_selectors/view_selector.php" class="button-link">Return to View Selector</a>
			<a href="../view/auth/afterLogin.php" class="button-link">Return to Action Menu</a>
		</div>
	</div>
</body>
</html>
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
		function libraryCatalogSearch(){
			window.open("/../madisoncc/modules/library/forms/library_catalog_search.php");
		}
	</script>
	<head>
		<meta charset="UTF-8">
		<title>Book Catalog</title>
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
			<h1>Book Catalog</h1>
			<button class="block"; onclick="libraryCatalogSearch()">Search the Online Catalog</button>
			<?php

				$query = "SELECT title, author, isbn, category, location FROM library_catalog";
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
					echo "<tr><td colspan='100%' class='error-message'>No records found.</td></tr>";
				}

				echo "</table></div>";
			?>
			<div class="button-row">
				<a href="/madisoncc/modules/library/library-home.php" class="button-link" onclick="closeTab()">Close</a>
			</div>
		</div>
		
		
		<!-- Footer of the page. -->
		<?php
			$contactCategory = 'Library';
			include_once(__DIR__ . '/../../../includes/footer.php');
		?>
	</body>
</html>
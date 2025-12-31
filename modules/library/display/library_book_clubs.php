<!DOCTYPE html>
<?php
	$user = 'root';
	$password = '';
	$database = 'madisoncc';
	$servername='localhost:3306';
	$mysqli = new mysqli($servername, $user, $password, $database);
	if ($mysqli->connect_error) {
		die('Connect Error (' .
		$mysqli->connect_errno . ') '.
		$mysqli->connect_error);
	}
	$sql = " SELECT * FROM view_library_catalog_summary ";
	$result = $mysqli->query($sql);
	$mysqli->close();
?>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<title>MPL Book Clubs</title>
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
		
		<!-- Main body -->
		<div class="bookClub-layout">
			<div class="bookClub-container">
				<h1 class="bookClub">Book Clubs</h1>
				<p>Book clubs are groups of people who enjoy talking about and reading books.</p>
				<p>Book clubs at MPL are led by volunteers.</p>
				<p>Would you like to join a book club? Call 605-256-7525 for more information or stop by the library.</p>

				<h3 class="bookClub">Book of the Month</h3>
				<p>The Cost of Free Land by Rebecca Clarren</p>

				<h3 class="bookClub">Afternoon Book Club</h3>
				<p>Third Thursday of the month 1:30pm</p>

				<h3 class="bookClub">Evening Book Club</h3>
				<p>Third Thursday of the month 7:00pm</p>
			</div>

			<div class="image-slideshow">
				<div class="slides">
					<div class="slide">
						<img src="/madisoncc/images/library/BookClub.jpeg" alt="BookClub">
					</div>
					<div class="slide">
						<img src="/madisoncc/images/library/libraryEBC.jpeg" alt="libraryEBC">
					</div>
					<div class="slide">
						<img src="/madisoncc/images/library/libraryABC.jpeg" alt="libraryABC">
					</div>
				</div>
			</div>
		</div>

		
		<!-- Footer of the page. -->
		<?php
			$contactCategory = 'Library';
			include_once(__DIR__ . '/../../../includes/footer.php');
		?>

	</body>
</html>
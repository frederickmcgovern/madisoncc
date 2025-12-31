<?php
	// Include database connection
	require_once(__DIR__ . '/../../../config/DB_Connection.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$isbn = $_POST['isbn'] ?? '';
	$title = '';
	$author = '';
	$category = '';
	$data_fetched = false;
	
	// Handle fetching contact data when isbn is submitted
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_isbn'])) {
		if (empty($isbn)) {
			$error_message = "Please enter a valid ISBN.";
		} else {
			try {
				$sql = "SELECT isbn, title, author, category 
						FROM library_catalog WHERE isbn = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("s", $isbn);
				$stmt->execute();
				$result = $stmt->get_result();
				
				if ($result->num_rows === 0) {
					$error_message = "No record found with the provided ISBN.";
					$title = '';
					$author = '';
					$category = '';
				} else {
					$book = $result->fetch_assoc();
					$title = $book['title'];
					$author = $book['author'];
					$category = $book['category'];
					$data_fetched = true;
				}
				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$error_message = "An unexpected error occurred: " . htmlspecialchars($e->getMessage());
			}
		}
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Find Book By ISBN</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script>
		function closeTab(){
			window.close();
		}
	</script>
</head>
<body class="catalog-wrapper">
	<!-- Shared header -->
	<?php
		$contactCategory = 'Library';
		$pageTitle = "Madison Public Library";
		$pageHeading = "Madison Public Library";
		include_once(__DIR__ . '/../../../includes/header.php');
	?>
	<main>
		<form action="" method="post" class="view-form">
			<h1 class="form-title">Find Book</h1>
			<div>
				<label for="isbn">ISBN:</label>
				<input type="text" id="isbn" name="isbn" value="<?= htmlspecialchars($isbn) ?>" required>
				<div class="button-row">
					<button type="submit" name="fetch_isbn" value="1" class="button-link">Search for ISBN</button>
					<a href="/madisoncc/modules/library/display/library_catalog_version3.php" class="button-link" onclick="closeTab()">Close</a>
				</div>	
			</div>
			<?php if ($error_message): ?>
				<span class="error-message"><?= htmlspecialchars($error_message) ?></span>
			<?php endif; ?>
		</form>
		
		<?php if ($data_fetched): ?>
			<form action="" method="post" class="view-form">
				<input type="hidden" name="isbn" value="<?= htmlspecialchars($isbn) ?>">
				 <div>
					<label for="title">Title:</label>
					<input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>">
				</div>
				<div>
					<label for="author">Author:</label>
					<input type="text" id="author" name="author" value="<?= htmlspecialchars($author) ?>">
				</div>
				<div>
					<label for="category">Category:</label>
					<input type="text" id="category" name="category" value="<?= htmlspecialchars($category) ?>">
				</div>
				
				 <!-- Display success or error message below the form with close button-->		
				<?php include_once(__DIR__ . '/../../../includes/display_message_close_library.php'); ?>			
			</form>
		<?php endif; ?>
	</main>
	<!-- Footer -->
	<?php
		$contactCategory = 'Library';
		include_once(__DIR__ . '/../../../includes/footer.php');
	?>
	$dbc->close();
</body>
</html>
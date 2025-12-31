<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables
	$success_message = '';
	$error_message = '';

	$catalog_id = $_POST['catalog_id'] ?? '';
	$isbn = '';
	$title = '';
	$author = '';
	$category = '';
	$location = '';
	$phys_desc = '';

	$data_fetched = false;

	// Handle fetching event data when catalog_id is submitted
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_catalog'])) {
		if (empty($catalog_id)) {
			$error_message = "Please enter the catalog ID.";
		} else {
			try {
				$sql = "SELECT isbn, title, author, category, location, phys_desc
						FROM library_catalog
						WHERE catalog_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("i", $catalog_id);
				$stmt->execute();
				$result = $stmt->get_result();

				if ($result->num_rows === 0) {
					$error_message = "No catalog record found with that ID.";
				} else {
					$row = $result->fetch_assoc();
					$isbn = $row['isbn'];
					$title = $row['title'];
					$author = $row['author'];
					$category = $row['category'];
					$location = $row['location'];
					$phys_desc = $row['phys_desc'];
					$data_fetched = true;
				}
				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$error_message = "An unexpected error occurred: " . htmlspecialchars($e->getMessage());
			}
		}
		$dbc->close();
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Update Library Catalog Entry</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form">
		<h1 class="form-title">Update Library Catalog Entry</h1>

		<div>
			<label for="catalog_id">Catalog ID:</label>
			<input type="number" id="catalog_id" name="catalog_id" value="<?= htmlspecialchars($catalog_id) ?>" required>
			<div class="button-row">
				<button type="submit" name="fetch_catalog" value="1" class="button-link">Fetch Record</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
			</div>	
		</div>

		<?php if ($error_message): ?>
			<span class="error-message"><?= htmlspecialchars($error_message) ?></span>
		<?php endif; ?>
	</form>

	<?php if ($data_fetched): ?>
	<form action="../../handlers/handle_update_library_catalog.php" method="post" class="view-form" onsubmit="return validateLibraryCatalog(this)">
		<input type="hidden" name="catalog_id" value="<?= htmlspecialchars($catalog_id) ?>">

		<div>
			<label for="isbn">ISBN:</label>
			<input type="text" id="isbn" name="isbn" value="<?= htmlspecialchars($isbn) ?>" required="required" placeholder="Digits only, max 13">
		</div>

		<div>
			<label for="title">Book Title:</label>
			<input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>" required="required">
		</div>

		<div>
			<label for="author">Author:</label>
			<input type="text" id="author" name="author" value="<?= htmlspecialchars($author) ?>" required="required">
		</div>

		<div>
			<label for="category">Category:</label>
			<input type="text" id="category" name="category" value="<?= htmlspecialchars($category) ?>" required="required">
		</div>

		<div>
			<label for="location">Location:</label>
			<input type="text" id="location" name="location" value="<?= htmlspecialchars($location) ?>" required="required">
		</div>

		<div>
			<label for="phys_desc">Physical Description:</label>
			<input type="text" id="phys_desc" name="phys_desc" value="<?= htmlspecialchars($phys_desc) ?>" required="required">
		</div>

		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" name="update_library_catalog" value="1" class="button-link">Submit</button>
			<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
		</div>
	</form>
	<?php endif; ?>
</body>
</html>

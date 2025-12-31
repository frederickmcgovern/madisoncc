<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');
    
	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$isbn = $_POST['isbn'] ?? '';
	$title = $_POST['title'] ?? '';
	$author = $_POST['author'] ?? '';
	$category = $_POST['category'] ?? '';
	$location = $_POST['location'] ?? '';
	$phys_desc = $_POST['phys_desc'] ?? '';

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$user_id = $_SESSION['user_id'];
		
		// Complete all validation checks
		if (!empty($isbn)) {
			if (!ctype_digit($isbn)) {
				$error_message = "ISBN must contain digits only (no hyphens or letters).";
				$okay = false;
			} elseif (strlen($isbn) > 13) {
				$error_message = "ISBN must not exceed 13 characters.";
				$okay = false;
			}
		}
		
		if (empty($title)) {
			$error_message = "Please enter the book title.";
			$okay = false;
		}
		
		if (empty($author)) {
			$error_message = "Please enter the author.";
			$okay = false;
		}
		
		if (empty($category)) {
			$error_message = "Please enter the book category.";
			$okay = false;
		}

		if (empty($location)) {
			$error_message = "Please enter the book location.";
			$okay = false;
		}

		if (empty($phys_desc)) {
			$error_message = "Please enter the book physical description.";
			$okay = false;
		}

		// If all validations passed, we can then insert the library catalog entry
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO library_catalog (isbn, title, author, category, location, phys_desc, created_by)
						VALUES (?, ?, ?, ?, ?, ?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("ssssssi", $isbn, $title, $author, $category, $location, $phys_desc, $user_id);
				
				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					// Clear the form fields on success
					$success_message = "Library catalog entry submitted successfully!";
					$isbn = '';
					$title = '';
					$author = '';
					$category = '';
					$location = '';
					$phys_desc = '';
				} else {
					$error_message = "Failed to insert the library catalog entry.";
				}
				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "This library catalog entry already exists.";
				} else {
					$error_message = "An unexpected error occurred: " . htmlspecialchars($e->getMessage());
				}
			}
		}
		$dbc->close();
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Insert Library Catalog</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
    <script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
    <form action="" method="post" class="view-form" onsubmit="return validateLibraryCatalog(this)">
        <h1 class="form-title">Insert New Library Catalog Entry</h1>
		
		<div>
			<label for="isbn">ISBN:</label>
			<input type="text" id="isbn" name="isbn" value="<?= htmlspecialchars($isbn) ?>" required="required">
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
			<button type="submit" class="button-link">Submit</button>
			<a href="../../view/form_selectors/insert_selector.php" class="button-link">Return to Insert Menu</a>
		</div>
    </form>
</body>
</html>

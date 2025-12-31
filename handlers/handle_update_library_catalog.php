<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	// Form submission handling for updating library catalog
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_library_catalog'])) {
		$catalog_id = $_POST['catalog_id'] ?? '';
		$isbn = $_POST['isbn'] ?? '';
		$title = $_POST['title'] ?? '';
		$author = $_POST['author'] ?? '';
		$category = $_POST['category'] ?? '';
		$location = $_POST['location'] ?? '';
		$phys_desc = $_POST['phys_desc'] ?? '';
		$user_id = $_SESSION['user_id'];
		$okay = true;

		// Complete all validation checks
		if (empty($catalog_id)) {
			$error_message = "Catalog ID is missing.";
			$okay = false;
		}
		if (empty($isbn)) {
			$error_message = "Please enter the ISBN.";
			$okay = false;
		} elseif (!preg_match('/^\d{10,13}$/', $isbn)) {
			$error_message = "ISBN must be 10–13 digits only.";
			$okay = false;
		}
		if (empty($title)) {
			$error_message = "Please enter the book title.";
			$okay = false;
		}
		if (empty($author)) {
			$error_message = "Please enter the author name.";
			$okay = false;
		}
		if (empty($category)) {
			$error_message = "Please enter the category.";
			$okay = false;
		}
		if (empty($location)) {
			$error_message = "Please enter the location.";
			$okay = false;
		}
		if (empty($phys_desc)) {
			$error_message = "Please enter the physical description.";
			$okay = false;
		}

		// If all validations passed, update the library catalog
		if ($okay) {
			try {
				require_once(__DIR__ . '/../config/DB_Connection.php');

				$sql = "UPDATE library_catalog 
						SET isbn = ?, title = ?, author = ?, category = ?, location = ?, phys_desc = ?, updated_at = CURRENT_TIMESTAMP, updated_by = ?
						WHERE catalog_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("ssssssii", $isbn, $title, $author, $category, $location, $phys_desc, $user_id, $catalog_id);

				$stmt->execute();

				if ($stmt->affected_rows > 0) {
					$success_message = "Library catalog record updated successfully!";
				} else {
					$error_message = "No changes made or catalog ID not found.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = '';
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "A book with this ISBN already exists.";
				} else {
					$error_message = "An unexpected error occurred: " . htmlspecialchars($e->getMessage());
				}
			}
			$dbc->close();
		}
	} else {
		$error_message = "Invalid request.";
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Library Catalog Result</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
    <div class="result-container">
        <h1 class="form-title">Update Library Catalog Result</h1>

        <?php require_once(__DIR__ . '/../includes/display_message.php'); ?>

        <div class="button-row">
            <a href="../forms/update/update_library_card_request.php" class="button-link">Update Another Request</a>
            <a href="../view/form_selectors/update_selector.php" class="button-link">Return to Update Selector</a>
        </div>
    </div>
</body>
</html>

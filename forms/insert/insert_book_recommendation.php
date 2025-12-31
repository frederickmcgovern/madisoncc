<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');
	
	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$title = $_POST['title'] ?? '';
	$author = $_POST['author'] ?? '';
	$isbn = $_POST['isbn'] ?? '';
	$reason = $_POST['reason'] ?? '';
	$is_active = $_POST['is_active'] ?? '';

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($title)) {
			$error_message = "Please enter the book title.";
			$okay = false;
		}

		if (empty($author)) {
			$error_message = "Please enter the books author.";
			$okay = false;
		}
		
		if (!empty($isbn)) {
			if (!ctype_digit($isbn)) {
				$error_message = "ISBN must contain digits only (no hyphens or letters).";
				$okay = false;
			} elseif (strlen($isbn) > 13) {
				$error_message = "ISBN must not exceed 13 characters.";
				$okay = false;
			}
		}
		
		if (empty($reason)) {
			$error_message = "Please enter a reson for the recommendation.";
			$okay = false;
		}

		if (!isset($_POST['is_active']) || $_POST['is_active'] === '') {
			$error_message = "Please select whether the article should be featured.";
			$okay = false;
		} else {
			$valid_values = ['1', '0'];
			if (!in_array($_POST['is_active'], $valid_values)) {
				$error_message = "Invalid value selected for 'Feature this article?'.";
				$okay = false;
			} else {
				$is_active = (int) $_POST['is_active'];
			}
		}

		// If all validations passed, we can then insert the recommendation
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO book_recommendations (title, author, isbn, reason, is_active, created_by) 
						VALUES (?, ?, ?, ?, ?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("ssssii", $title, $author, $isbn, $reason, $is_active, $user_id);

				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$success_message = "Book recommendation submitted successfully!";
					// Clear the form fields on success
					$title = '';
					$author = '';
					$isbn = '';
					$reason = '';
					$is_active = '';
				} else {
					$error_message = "Failed to insert the book recommendation.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "The book recommendation already exists.";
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
    <title>Insert Book Recommendation</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form" onsubmit="return validateBookRecommendation(this)">

        <h1 class="form-title">Insert Book Recommendation</h1>
		
        <div>
            <label for="title">Book Title:</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>" required="required">
        </div>
		
        <div>
            <label for="author">Author:</label>
            <input type="text" id="author" name="author" value="<?= htmlspecialchars($author) ?>" required="required">
        </div>
		
        <div>
            <label for="isbn">ISBN:</label>
            <input type="text" id="isbn" name="isbn" value="<?= htmlspecialchars($isbn) ?>" required="required">
        </div>
		
        <div>
            <label for="reason">Reason for Recommendation:</label><br>
            <textarea id="reason" name="reason" rows="4" cols="50"><?= htmlspecialchars($reason) ?></textarea>
        </div>
		
        <div>
            <label for="is_active">Active Recommendation?</label>
            <select id="is_active" name="is_active" required="required">
                <option value="">-- Select --</option>
                <option value="1" <?= $is_active === 1 ? 'selected' : '' ?>>Yes</option>
                <option value="0" <?= $is_active === 0 ? 'selected' : '' ?>>No</option>
            </select>
        </div>
		
		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" class="button-link">Submit</button>
			<a href="../../view/form_selectors/insert_selector.php" class="button-link">Return to Insert Menu</a>
		</div>
    </form>
</body>
</html>
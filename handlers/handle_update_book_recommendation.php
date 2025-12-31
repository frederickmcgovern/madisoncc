<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	// Form submission handling for updating book recommendation
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_book_recommendation'])) {
		$recommendation_id = $_POST['recommendation_id'] ?? '';
		$title = $_POST['title'] ?? '';
		$author = $_POST['author'] ?? '';
		$isbn = $_POST['isbn'] ?? '';
		$reason = $_POST['reason'] ?? '';
		$is_active = $_POST['is_active'] ?? '';

		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($recommendation_id)) {
			$error_message = "Book ID is missing.";
			$okay = false;
		}
		
		if (empty($title)) {
			$error_message = "Please enter the book title.";
			$okay = false;
		}
		
		if (empty($author)) {
			$error_message = "Please enter the author's name.";
			$okay = false;
		}
		
		if (!empty($isbn) && !preg_match('/^\d{10,13}$/', $isbn)) {
			$error_message = "ISBN must be 10–13 digits only.";
			$okay = false;
		}
		
		if (empty($reason)) {
			$error_message = "Please enter the reason for recommendation.";
			$okay = false;
		}
		
		if ($is_active !== "0" && $is_active !== "1") {
			$error_message = "Please select a valid active status.";
			$okay = false;
		}

		// If all validations passed, update the book recommendation
		if ($okay) {
			try {
				require_once(__DIR__ . '/../config/DB_Connection.php');

				$sql = "UPDATE book_recommendations 
						SET title = ?, author = ?, isbn = ?, reason = ?, is_active = ?, updated_at = CURRENT_TIMESTAMP, updated_by = ? 
						WHERE recommendation_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("ssssiii", $title, $author, $isbn, $reason, $is_active, $user_id, $recommendation_id);

				$stmt->execute();

				if ($stmt->affected_rows > 0) {
					$success_message = "Book recommendation updated successfully!";
				} else {
					$error_message = "No changes made or book ID not found.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = '';
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "A recommendation with this title and author already exists.";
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
    <title>Update Book Recommendation Result</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
    <div class="result-container">
        <h1 class="form-title">Update Book Recommendation Result</h1>

        <?php require_once(__DIR__ . '/../includes/display_message.php'); ?>

        <div class="button-row">
            <a href="../forms/update/update_book_recommendation.php" class="button-link">Update Another Recommendation</a>
            <a href="../view/form_selectors/update_selector.php" class="button-link">Return to Update Selector</a>
        </div>
    </div>
</body>
</html>

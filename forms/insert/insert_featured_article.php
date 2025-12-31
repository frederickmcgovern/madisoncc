<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$title = $_POST['title'] ?? '';
	$content_url = $_POST['content_url'] ?? '';
	$category = $_POST['category'] ?? '';
	$is_featured = $_POST['is_featured'] ?? '';

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($title)) {
			$error_message = "Please enter the article title.";
			$okay = false;
		}

		if (empty($content_url)) {
			$error_message = "Please enter the content URL.";
			$okay = false;
		}

		if (empty($category)) {
			$error_message = "Please select a category.";
			$okay = false;
		}

		if (!isset($_POST['is_featured']) || $_POST['is_featured'] === '') {
			$error_message = "Please select whether the article should be featured.";
			$okay = false;
		} else {
			$valid_values = ['1', '0'];
			if (!in_array($_POST['is_featured'], $valid_values)) {
				$error_message = "Invalid value selected for 'Feature this article?'.";
				$okay = false;
			} else {
				$is_featured = (int) $_POST['is_featured'];
			}
		}

		// If all validations passed, we can then insert the featured article
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO featured_articles (title, content_url, category, is_featured, created_by) 
						VALUES (?, ?, ?, ?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("sssii", $title, $content_url, $category, $is_featured, $user_id);

				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$success_message = "Featured article submitted successfully!";
					// Clear the form fields on success
					$title = '';
					$content_url = '';
					$category = '';
					$is_featured = '';
				} else {
					$error_message = "Failed to insert the featured article.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "The featured article already exists.";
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
    <title>Insert Featured Article</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form" onsubmit="return validateArticle(this)" novalidate>
        <h1 class="form-title">Insert Featured Article</h1>
		
        <div>
            <label for="title">Article Title:</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>" required="required">
        </div>
		
        <div>
            <label for="content_url">Content URL:</label>
            <input type="url" id="content_url" name="content_url" value="<?= htmlspecialchars($content_url) ?>" required="required">
        </div>
		
        <div>
            <label for="category">Category:</label>
            <select id="category" name="category" required="required">
                <option value="">-- Select a Category --</option>
                <option value="Library" <?= $category === 'Library' ? 'selected' : '' ?>>Library</option>
                <option value="Education" <?= $category === 'Education' ? 'selected' : '' ?>>Education</option>
                <option value="Health" <?= $category === 'Health' ? 'selected' : '' ?>>Health</option>
                <option value="Community" <?= $category === 'Community' ? 'selected' : '' ?>>Community</option>
            </select>
        </div>
		
        <div>
            <label for="is_featured">Feature this article?</label>
            <select id="is_featured" name="is_featured" required="required">
                <option value="">-- Select --</option>
                <option value="1" <?= $is_featured === 1 ? 'selected' : '' ?>>Yes</option>
                <option value="0" <?= $is_featured === 0 ? 'selected' : '' ?>>No</option>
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
<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	// Form submission handling for updating event
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_featured_article'])) {
		$article_id   = $_POST['article_id'] ?? '';
		$title         = $_POST['title'] ?? '';
		$content_url   = $_POST['content_url'] ?? '';
		$category      = $_POST['category'] ?? '';
		$is_featured   = $_POST['is_featured'] ?? '';

		$okay = true;
		$user_id = $_SESSION['user_id'];

		if (empty($article_id)) {
			$error_message = "Featured ID is missing.";
			$okay = false;
		}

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

		if ($is_featured !== "0" && $is_featured !== "1") {
			$error_message = "Please select a valid featured status.";
			$okay = false;
		}

		if ($okay) {
			try {
				$sql = "UPDATE featured_articles 
						SET title = ?, content_url = ?, category = ?, is_featured = ?, updated_at = CURRENT_TIMESTAMP, updated_by = ? 
						WHERE article_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("sssiii", $title, $content_url, $category, $is_featured, $user_id, $article_id);
				$stmt->execute();

				if ($stmt->affected_rows > 0) {
					$success_message = "Featured article updated successfully!";
				} else {
					$error_message = "No changes made or article ID not found.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = '';
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "A featured article with this URL already exists.";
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
    <title>Update Article Result</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
    <div class="result-container">
        <h1 class="form-title">Update Article Result</h1>
		
        <?php require_once(__DIR__ . '/../includes/display_message.php'); ?>
		
        <div class="button-row">
			<a href="../forms/update/update_featured_article.php" class="button-link">Update Another Article</a>
            <a href="../view/form_selectors/update_selector.php" class="button-link">Return to Update Selector</a>
        </div>
    </div>
</body>
</html>

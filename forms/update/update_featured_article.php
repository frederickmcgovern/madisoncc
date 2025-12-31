<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables
	$success_message = '';
	$error_message = '';
	
	$article_id = $_POST['article_id'] ?? '';
	$title = '';
	$content_url = '';
	$category = '';
	$is_featured = '';
	
	$data_fetched = false;

	// Handle fetching event data when article_id is submitted
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_article'])) {
		if (empty($article_id)) {
			$error_message = "Please enter a featured article ID.";
		} else {
			try {
				$sql = "SELECT title, content_url, category, is_featured FROM featured_articles WHERE article_id = ?";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("i", $article_id);
				$stmt->execute();
				$result = $stmt->get_result();

				if ($result->num_rows === 0) {
					$error_message = "No featured article found with the provided ID.";
				} else {
					$row = $result->fetch_assoc();
					$title = $row['title'];
					$content_url = $row['content_url'];
					$category = $row['category'];
					$is_featured = $row['is_featured'];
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
	<title>Update Featured Article</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form">
		<h1 class="form-title">Update Featured Article</h1>
		
		<div>
			<label for="article_id">Featured ID:</label>
			<input type="number" id="article_id" name="article_id" value="<?= htmlspecialchars($article_id) ?>" required>
			<div class="button-row">
				<button type="submit" name="fetch_article" value="1" class="button-link">Fetch Article</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
			</div>	
		</div>
		
		<?php if ($error_message): ?>
			<span class="error-message"><?= htmlspecialchars($error_message) ?></span>
		<?php endif; ?>
	</form>

    <?php if ($data_fetched): ?>
		<form action="../../handlers/handle_update_featured_article.php" method="post" class="view-form" onsubmit="return validateFeaturedArticle(this)">
			<input type="hidden" name="article_id" value="<?= htmlspecialchars($article_id) ?>">
			
			<div>
				<label for="title">Article Title:</label>
				<input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>">
			</div>
			
			<div>
				<label for="content_url">Content URL:</label>
				<input type="text" id="content_url" name="content_url" value="<?= htmlspecialchars($content_url) ?>">
			</div>
			
			<div>
				<label for="category">Category:</label>
				<select id="category" name="category">
					<option value="">-- Select a Category --</option>
					<option value="Library" <?= $category === 'Library' ? 'selected' : '' ?>>Library</option>
					<option value="Education" <?= $category === 'Education' ? 'selected' : '' ?>>Education</option>
					<option value="Health" <?= $category === 'Health' ? 'selected' : '' ?>>Health</option>
					<option value="Community" <?= $category === 'Community' ? 'selected' : '' ?>>Community</option>
				</select>
			</div>
			
			<div>
				<label for="is_featured">Is Featured:</label>
				<select id="is_featured" name="is_featured">
					<option value="">-- Select --</option>
					<option value="1" <?= $is_featured == 1 ? 'selected' : '' ?>>Yes</option>
					<option value="0" <?= $is_featured == 0 ? 'selected' : '' ?>>No</option>
				</select>
			</div>
			
			<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>
			
			<div class="button-row">
				<button type="submit" name="update_featured_article" value="1" class="button-link">Submit</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
			</div>
	</form>
	<?php endif; ?>
</body>
</html>

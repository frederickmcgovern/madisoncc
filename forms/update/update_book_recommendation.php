<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	$recommendation_id = $_POST['recommendation_id'] ?? '';
	$title = '';
	$author = '';
	$isbn = '';
	$reason = '';
	$is_active = '';

	$data_fetched = false;

	// Handle fetching data when primary key is submitted
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_book'])) {
		if (empty($recommendation_id)) {
			$error_message = "Please enter a recommendation ID.";
		} else {
			try {
				$sql = "SELECT title, author, isbn, reason, is_active
						FROM book_recommendations WHERE recommendation_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("i", $recommendation_id);
				$stmt->execute();
				$result = $stmt->get_result();

				if ($result->num_rows === 0) {
					$error_message = "No recommendation found with the provided ID.";
					$title = '';
					$author = '';
					$isbn = '';
					$reason = '';
					$is_active = '';
				} else {
					$book = $result->fetch_assoc();
					$title = $book['title'];
					$author = $book['author'];
					$isbn = $book['isbn'];
					$reason = $book['reason'];
					$is_active = $book['is_active'];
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
    <title>Fetch Book Recommendation for Update</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
    <form action="" method="post" class="view-form">
        <h1 class="form-title">Update Book Recommendation</h1>

        <div>
            <label for="recommendation_id">Recommendation ID:</label>
            <input type="number" id="recommendation_id" name="recommendation_id" value="<?= htmlspecialchars($recommendation_id) ?>" required>
			<div class="button-row">
				<button type="submit" name="fetch_book" value="1" class="button-link">Fetch Book</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
			</div>	
        </div>

        <?php if ($error_message): ?>
            <span class="error-message"><?= htmlspecialchars($error_message) ?></span>
        <?php endif; ?>
    </form>

    <?php if ($data_fetched): ?>
    <form action="../../handlers/handle_update_book_recommendation.php" method="post" class="view-form" onsubmit="return validateBookRecommendation(this)">
        
		<input type="hidden" name="recommendation_id" value="<?= htmlspecialchars($recommendation_id) ?>">
		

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
            <input type="text" id="isbn" name="isbn" value="<?= htmlspecialchars($isbn) ?>" placeholder="13-digit ISBN">
        </div>

        <div>
            <label for="reason">Reason for Recommendation:</label>
            <input type="text" id="reason" name="reason" value="<?= htmlspecialchars($reason) ?>" required="required">
        </div>

        <div>
            <label for="is_active">Active Recommendation?</label>
            <select id="is_active" name="is_active" required="required">
                <option value="">-- Select --</option>
                <option value="1" <?= $is_active === 1 || $is_active === '1' ? 'selected' : '' ?>>Yes</option>
                <option value="0" <?= $is_active === 0 || $is_active === '0' ? 'selected' : '' ?>>No</option>
            </select>
        </div>

		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

        <div class="button-row">
            <button type="submit" name="update_book_recommendation" value="1" class="button-link">Submit</button>
            <a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
        </div>
    </form>
    <?php endif; ?>
</body>
</html>

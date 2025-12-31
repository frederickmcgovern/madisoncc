<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables
	$success_message = '';
	$error_message = '';

	$notice_id = $_POST['notice_id'] ?? '';
	$message = '';
	$start_date = '';
	$end_date = '';
	
	$data_fetched = false;

	// Handle fetching event data when notice_id is submitted
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_notice'])) {
		if (empty($notice_id)) {
			$error_message = "Please enter the notice ID.";
		} else {
			try {
				require_once(__DIR__ . '/../../config/DB_Connection.php');

				$sql = "SELECT message, start_date, end_date FROM notices WHERE notice_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("i", $notice_id);
				$stmt->execute();
				$result = $stmt->get_result();

				if ($result->num_rows === 0) {
					$error_message = "No notice found with that ID.";
				} else {
					$row = $result->fetch_assoc();
					$message = $row['message'];
					$start_date = $row['start_date'];
					$end_date = $row['end_date'];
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
	<title>Update Notice</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form">
		<h1 class="form-title">Update Notice</h1>

		<div>
			<label for="notice_id">Notice ID:</label>
			<input type="number" id="notice_id" name="notice_id" value="<?= htmlspecialchars($notice_id) ?>" required>
			<div class="button-row">
				<button type="submit" name="fetch_notice" value="1" class="button-link">Fetch Notice</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
			</div>
		</div>

		<?php if ($error_message): ?>
			<span class="error-message"><?= htmlspecialchars($error_message) ?></span>
		<?php endif; ?>
	</form>

	<?php if ($data_fetched): ?>
	<form action="../../handlers/handle_update_notice.php" method="post" class="view-form" onsubmit="return validateNotice(this)">
		<input type="hidden" name="notice_id" value="<?= htmlspecialchars($notice_id) ?>">

		<div>
			<label for="message">Notice Message:</label>
			<textarea id="message" name="message" rows="3" required><?= htmlspecialchars($message) ?></textarea>
		</div>

		<div>
			<label for="start_date">Start Date:</label>
			<input type="date" id="start_date" name="start_date" value="<?= htmlspecialchars($start_date) ?>" required>
		</div>

		<div>
			<label for="end_date">End Date:</label>
			<input type="date" id="end_date" name="end_date" value="<?= htmlspecialchars($end_date) ?>" required>
		</div>

		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" name="update_notice" value="1" class="button-link">Submit</button>
			<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
		</div>
	</form>
	<?php endif; ?>
</body>
</html>

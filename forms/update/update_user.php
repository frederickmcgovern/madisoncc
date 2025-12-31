<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables
	$success_message = '';
	$error_message = '';

	$user_id = $_POST['user_id'] ?? '';
	$username = '';
	$email = '';

	$data_fetched = false;

	// Handle fetching event data when user_id is submitted
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_user'])) {
		if (empty($user_id)) {
			$error_message = "Please enter the user ID.";
		} else {
			try {
				$sql = "SELECT username, email FROM users WHERE user_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("i", $user_id);
				$stmt->execute();
				$result = $stmt->get_result();

				if ($result->num_rows === 0) {
					$error_message = "No user found with that ID.";
				} else {
					$row = $result->fetch_assoc();
					$username = $row['username'];
					$email = $row['email'];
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
	<title>Update User</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form">
		<h1 class="form-title">Update User</h1>

		<div>
			<label for="user_id">User ID:</label>
			<input type="number" id="user_id" name="user_id" value="<?= htmlspecialchars($user_id) ?>" required>
			<div class="button-row">
				<button type="submit" name="fetch_user" value="1" class="button-link">Fetch User</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
			</div>	
		</div>

		<?php if ($error_message): ?>
			<span class="error-message"><?= htmlspecialchars($error_message) ?></span>
		<?php endif; ?>
	</form>

	<?php if ($data_fetched): ?>
	<form action="../../handlers/handle_update_user.php" method="post" class="view-form" onsubmit="return validateUser(this)">
		<input type="hidden" name="user_id" value="<?= htmlspecialchars($user_id) ?>">

		<div>
			<label for="username">Username:</label>
			<input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" required="required">
		</div>

		<div>
			<label for="email">Email Address:</label>
			<input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required="required">
		</div>

		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" name="update_user" value="1" class="button-link">Submit</button>
			<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
		</div>
	</form>
	<?php endif; ?>
</body>
</html>

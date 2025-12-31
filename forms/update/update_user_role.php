<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables
	$success_message = '';
	$error_message = '';

	$user_role_id = $_POST['user_role_id'] ?? '';
	$user_id = '';
	$role_id = '';

	$data_fetched = false;

	// Handle fetching event data when user_role_id is submitted
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_user_role'])) {
		if (empty($user_role_id)) {
			$error_message = "Please enter the user-role ID.";
		} else {
			try {
				$sql = "SELECT user_id, role_id
						FROM user_roles
						WHERE user_role_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("i", $user_role_id);
				$stmt->execute();
				$result = $stmt->get_result();

				if ($result->num_rows === 0) {
					$error_message = "No user-role match found with that ID.";
				} else {
					$row = $result->fetch_assoc();
					$user_id = $row['user_id'];
					$role_id = $row['role_id'];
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
	<title>Update User Role</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form">
		<h1 class="form-title">Update User Role Assignment</h1>

		<div>
			<label for="user_role_id">User-Role ID:</label>
			<input type="number" id="user_role_id" name="user_role_id" value="<?= htmlspecialchars($user_role_id) ?>" required>
			<div class="button-row">
				<button type="submit" name="fetch_user_role" value="1" class="button-link">Fetch Assignment</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
			</div>	
		</div>

		<?php if ($error_message): ?>
			<span class="error-message"><?= htmlspecialchars($error_message) ?></span>
		<?php endif; ?>
	</form>

	<?php if ($data_fetched): ?>
	<form action="../../handlers/handle_update_user_role.php" method="post" class="view-form" onsubmit="return validateUserRole(this)">
		<input type="hidden" name="user_role_id" value="<?= htmlspecialchars($user_role_id) ?>">

		<div>
			<label for="user_id">User ID:</label>
			<input type="number" id="user_id" name="user_id" value="<?= htmlspecialchars($user_id) ?>" required="required">
		</div>

		<div>
			<label for="role_id">Role ID:</label>
			<input type="number" id="role_id" name="role_id" value="<?= htmlspecialchars($role_id) ?>" required="required">
		</div>

		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" name="update_user_role" value="1" class="button-link">Submit</button>
			<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
		</div>
	</form>
	<?php endif; ?>
</body>
</html>

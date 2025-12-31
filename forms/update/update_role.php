<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	$role_id = $_POST['role_id'] ?? '';
	$role_name = '';
	
	$data_fetched = false;

	// Handle fetching event data when role_id is submitted
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_role'])) {
		if (empty($role_id)) {
			$error_message = "Please enter the role ID.";
		} else {
			try {
				require_once(__DIR__ . '/../../config/DB_Connection.php');

				$sql = "SELECT role_name FROM roles WHERE role_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("i", $role_id);
				$stmt->execute();
				$result = $stmt->get_result();

				if ($result->num_rows === 0) {
					$error_message = "No role found with that ID.";
				} else {
					$row = $result->fetch_assoc();
					$role_name = $row['role_name'];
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
	<title>Update Role</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
	<form action="" method="post" class="view-form">
		<h1 class="form-title">Update Role</h1>

		<div>
			<label for="role_id">Role ID:</label>
			<input type="number" id="role_id" name="role_id" value="<?= htmlspecialchars($role_id) ?>" required>
			<div class="button-row">
				<button type="submit" name="fetch_role" value="1" class="button-link">Fetch Role</button>
				<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
			</div>
		</div>

		<?php if ($error_message): ?>
			<span class="error-message"><?= htmlspecialchars($error_message) ?></span>
		<?php endif; ?>
	</form>

	<?php if ($data_fetched): ?>
	<form action="../../handlers/handle_update_role.php" method="post" class="view-form">
		<input type="hidden" name="role_id" value="<?= htmlspecialchars($role_id) ?>">

		<div>
			<label for="role_name">Role Name:</label>
			<input type="text" id="role_name" name="role_name" value="<?= htmlspecialchars($role_name) ?>" required>
		</div>

		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" name="update_role" value="1" class="button-link">Submit</button>
			<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
		</div>
	</form>
	<?php endif; ?>
</body>
</html>

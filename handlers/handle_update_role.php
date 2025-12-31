<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	// Form submission handling for updating role
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_role'])) {
		$role_id = $_POST['role_id'] ?? '';
		$role_name = $_POST['role_name'] ?? '';

		$okay = true;
		$user_id = $_SESSION['user_id'];
		
		// Complete all validation checks
		if (empty($role_id)) {
			$error_message = "Role ID is missing.";
			$okay = false;
		}

		if (empty($role_name)) {
			$error_message = "Please enter the role name.";
			$okay = false;
		}

		// If all validations passed, update the role
		if ($okay) {
			try {
				require_once(__DIR__ . '/../config/DB_Connection.php');

				$sql = "UPDATE roles 
						SET role_name = ?, updated_at = CURRENT_TIMESTAMP, updated_by = ? 
						WHERE role_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("sii", $role_name, $user_id, $role_id);
				$stmt->execute();

				if ($stmt->affected_rows > 0) {
					$success_message = "Role updated successfully!";
				} else {
					$error_message = "No changes made or role ID not found.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = '';
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "A role with this name already exists.";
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
	<title>Update Role Result</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
	<div class="result-container">
		<h1 class="form-title">Update Role Result</h1>

		<?php require_once(__DIR__ . '/../includes/display_message.php'); ?>

		<div class="button-row">
			<a href="../forms/update/update_role.php" class="button-link">Update Another Role</a>
			<a href="../view/form_selectors/update_selector.php" class="button-link">Return to Update Selector</a>
		</div>
	</div>
</body>
</html>

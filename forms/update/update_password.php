<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$username = $_POST['username'] ?? '';
	$current_password = $_POST['current_password'] ?? '';
	$new_password = $_POST['new_password'] ?? '';

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($username)) {
			$error_message = "Please enter a username.";
			$okay = false;
		}

		if (empty($current_password)) {
			$error_message = "Please enter your current password.";
			$okay = false;
		}

		if (empty($new_password)) {
			$error_message = "Please enter a new password.";
			$okay = false;
		} elseif (strlen($new_password) < 8) {
			$error_message = "New password must be at least 8 characters long.";
			$okay = false;
		}

		// Query execution to validate that there exists a record for submitted username
		if ($okay) {
			try {
				$sql = "SELECT user_id, username, password_hash FROM users WHERE username = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("s", $username);
				$stmt->execute();
				$result = $stmt->get_result();
				
				if ($result->num_rows === 0) {
					$error_message = "Invalid username entered.";
					$okay = false;
				} else {
					// Verify current password before allowing update
					$user = $result->fetch_assoc();
					if (!password_verify($current_password, $user['password_hash'])) {
						$error_message = "Invalid current password entered.";
						$okay = false;
					}
				}
				$stmt->close();

				// Since record exists, execute the update statement based on submitted username
				if ($okay) {
					$new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
					$sql = "UPDATE users SET password_hash = ?, updated_at = CURRENT_TIMESTAMP, updated_by = ? WHERE username = ?";
					$stmt = $dbc->prepare($sql);
					$stmt->bind_param("sis", $new_password_hash, $user_id, $username);
					$stmt->execute();

					// Check if the update was successful
					if ($stmt->affected_rows > 0) {
						$success_message = "Password updated successfully!";
						// Clear the form fields on success in case user wants to process another change
						$username = '';
						$current_password = '';
						$new_password = '';
					} else {
						$error_message = "Failed to update the password.";
					}
					$stmt->close();
				}
			} catch (mysqli_sql_exception $e) {
				$error_message = "An unexpected error occurred: " . htmlspecialchars($e->getMessage());
			}
		}
		$dbc->close();
	}
?>
<!-- Form to display to user -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Password</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form" onsubmit="return validatePasswordUpdate(this)" novalidate>
        <h1 class="form-title">Update Password</h1>
        <div>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" required="required">
        </div>
		
        <div>
            <label for="current_password">Current Password:</label>
            <input type="password" id="current_password" name="current_password" required="required">
        </div>
		
        <div>
            <label for="new_password">New Password:</label>
            <input type="password" id="new_password" name="new_password" required="required">
        </div>
		
		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>
		
		<div class="button-row">
			<button type="submit" class="button-link">Submit</button>
			<a href="../../view/form_selectors/update_selector.php" class="button-link">Return to Update Menu</a>
		</div>
    </form>
</body>
</html>
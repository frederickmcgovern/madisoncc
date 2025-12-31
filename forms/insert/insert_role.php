<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$role_name = $_POST['role_name'] ?? '';

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($role_name)) {
			$error_message = "Please enter the role name.";
			$okay = false;
		}

		// If all validations passed, we can then insert the role
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO roles (role_name, created_by) 
						VALUES (?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("si", $role_name, $user_id);

				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$success_message = "Role submitted successfully!";
					// Clear the form fields on success
					$role_name = '';
				} else {
					$error_message = "Failed to insert the role.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "The role already exists.";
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
    <title>Insert New Role</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form" onsubmit="return validateRole(this)" novalidate>
        <h1 class="form-title">Insert New Role</h1>
        <div>
            <label for="role_name">Role Name:</label>
            <input type="text" id="role_name" name="role_name" value="<?= htmlspecialchars($role_name) ?>" required="required">
        </div>
		
		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" class="button-link">Submit</button>
			<a href="../../view/form_selectors/insert_selector.php" class="button-link">Return to Insert Menu</a>
		</div>
    </form>
</body>
</html>
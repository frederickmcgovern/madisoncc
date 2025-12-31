<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$user_id = $_POST['user_id'] ?? '';
	$role_id = $_POST['role_id'] ?? '';

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$created_by = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($user_id)) {
			$error_message = "Please select a user.";
			$okay = false;
		}

		if (empty($role_id)) {
			$error_message = "Please select a role.";
			$okay = false;
		}

		// If all validations passed, we can then insert the user-role mapping
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO user_roles (user_id, role_id, created_by) 
						VALUES (?, ?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("iii", $user_id, $role_id, $created_by);

				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$success_message = "Role assigned to user successfully!";
					// Clear the form fields on success
					$user_id = '';
					$role_id = '';
				} else {
					$error_message = "Failed to assign the role to the user.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "This role is already assigned to the user.";
				} else {
					$error_message = "An unexpected error occurred: " . htmlspecialchars($e->getMessage());
				}
			}
		}
	}

	// Fetch users and roles for dropdowns
	require_once(__DIR__ . "/../../config/DB_Connection.php");
	$users_query = "SELECT user_id, username FROM users ORDER BY username ASC";
	$users_result = $dbc->query($users_query);
	$roles_query = "SELECT role_id, role_name FROM roles ORDER BY role_name ASC";
	$roles_result = $dbc->query($roles_query);
	
	$dbc->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assign Role to User</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form" onsubmit="return validateUserRole(this)" novalidate>
        <h1 class="form-title">Assign Role to User</h1>
		
        <div>
            <label for="user_id">Select User:</label>
            <select id="user_id" name="user_id" required="required">
                <option value="">-- Select a User --</option>
                <?php while ($user = $users_result->fetch_assoc()): ?>
                    <option value="<?= $user['user_id'] ?>" <?= $user_id == $user['user_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($user['username']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
		
        <div>
            <label for="role_id">Select Role:</label>
            <select id="role_id" name="role_id" required="required">
                <option value="">-- Select a Role --</option>
                <?php while ($role = $roles_result->fetch_assoc()): ?>
                    <option value="<?= $role['role_id'] ?>" <?= $role_id == $role['role_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($role['role_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
		
		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" class="button-link">Submit</button>
			<a href="../../view/form_selectors/insert_selector.php" class="button-link">Return to Insert Menu</a>
		</div>
    </form>
</body>
</html>
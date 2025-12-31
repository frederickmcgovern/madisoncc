<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$user_id = $_POST['user_id'] ?? '';
	$resource_id = $_POST['resource_id'] ?? '';

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$created_by = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($user_id)) {
			$error_message = "Please select a user.";
			$okay = false;
		}

		if (empty($resource_id)) {
			$error_message = "Please select a resource.";
			$okay = false;
		}

		// If all validations passed, we can then insert the user-resource mapping
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO user_resources (user_id, resource_id, created_by) 
						VALUES (?, ?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("iii", $user_id, $resource_id, $created_by);

				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$success_message = "Resource assigned to user successfully!";
					// Clear the form fields on success
					$user_id = '';
					$resource_id = '';
				} else {
					$error_message = "Failed to assign the resource to the user.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "This resource is already assigned to the user.";
				} else {
					$error_message = "An unexpected error occurred: " . htmlspecialchars($e->getMessage());
				}
			}
		}
	}

	// Fetch users and resources for dropdowns
	require_once(__DIR__ . "/../../config/DB_Connection.php");
	$users_query = "SELECT user_id, username FROM users ORDER BY username ASC";
	$users_result = $dbc->query($users_query);
	$resource_query = "SELECT resource_id, resource_name FROM resources ORDER BY resource_name ASC";
	$resource_result = $dbc->query($resource_query);
	
	$dbc->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assign Resource to User</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/scripts/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form" onsubmit="return validateUserResource(this)" novalidate>
        <h1 class="form-title">Assign Resource to User</h1>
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
            <label for="resource_id">Select Resource:</label>
            <select id="resource_id" name="resource_id" required="required">
                <option value="">-- Select a Resource --</option>
                <?php while ($resource = $resource_result->fetch_assoc()): ?>
                    <option value="<?= $resource['resource_id'] ?>" <?= $resource_id == $resource['resource_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($resource['resource_name']) ?>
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
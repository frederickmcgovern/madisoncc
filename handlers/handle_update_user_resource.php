<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	// Form submission handling for updating user-resource link
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user_resource'])) {
		$user_res_id = $_POST['user_res_id'] ?? '';
		$user_id = $_POST['user_id'] ?? '';
		$resource_id = $_POST['resource_id'] ?? '';

		$okay = true;
		$admin_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($user_res_id)) {
			$error_message = "User resource link ID is missing.";
			$okay = false;
		}
		
		if (empty($user_id)) {
			$error_message = "Please select a user.";
			$okay = false;
		}
		
		if (empty($resource_id)) {
			$error_message = "Please select a resource.";
			$okay = false;
		}

		// If all validations passed, update the user-resource record
		if ($okay) {
			try {
				require_once(__DIR__ . '/../config/DB_Connection.php');

				$sql = "UPDATE user_resources
						SET user_id = ?, resource_id = ?, updated_at = CURRENT_TIMESTAMP, updated_by = ? 
						WHERE user_res_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("iiii", $user_id, $resource_id, $admin_id, $user_res_id);

				$stmt->execute();

				if ($stmt->affected_rows > 0) {
					$success_message = "User-resource link updated successfully!";
				} else {
					$error_message = "No changes made or link ID not found.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = '';
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "This user-resource link already exists.";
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
    <title>Update User Resource Link Result</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
    <div class="result-container">
        <h1 class="form-title">Update User Resource Link Result</h1>

        <?php require_once(__DIR__ . '/../includes/display_message.php'); ?>

        <div class="button-row">
            <a href="../forms/update/update_user_resource.php" class="button-link">Update Another Link</a>
            <a href="../view/form_selectors/update_selector.php" class="button-link">Return to Update Selector</a>
        </div>
    </div>
</body>
</html>

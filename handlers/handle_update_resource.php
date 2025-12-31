<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	// Form submission handling for updating resource
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_resource'])) {
		$resource_id = $_POST['resource_id'] ?? '';
		$resource_name = $_POST['resource_name'] ?? '';
		
		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($resource_id)) {
			$error_message = "Resource ID is missing.";
			$okay = false;
		}

		if (empty($resource_name)) {
			$error_message = "Please enter the resource name.";
			$okay = false;
		}

		// If all validations passed, update the resource
		if ($okay) {
			try {
				require_once(__DIR__ . '/../config/DB_Connection.php');

				$sql = "UPDATE resources 
						SET resource_name = ?, updated_at = CURRENT_TIMESTAMP, updated_by = ? 
						WHERE resource_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("sii", $resource_name, $user_id, $resource_id);
				$stmt->execute();

				if ($stmt->affected_rows > 0) {
					$success_message = "Resource updated successfully!";
				} else {
					$error_message = "No changes made or resource ID not found.";
				}

				$stmt->close();
				
			} catch (mysqli_sql_exception $e) {
				$success_message = '';
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "A resource with this name already exists.";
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
	<title>Update Resource Result</title>
	<link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
	<div class="result-container">
		<h1 class="form-title">Update Resource Result</h1>

		<?php require_once(__DIR__ . '/../includes/display_message.php'); ?>

		<div class="button-row">
			<a href="../forms/update/update_resource.php" class="button-link">Update Another Resource</a>
			<a href="../view/form_selectors/update_selector.php" class="button-link">Return to Update Selector</a>
		</div>
	</div>
</body>
</html>

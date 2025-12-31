<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$resource_name = $_POST['resource_name'] ?? '';

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($resource_name)) {
			$error_message = "Please enter the resource name.";
			$okay = false;
		}

		// If all validations passed, we can then insert the resource
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO resources (resource_name, created_by) 
						VALUES (?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("si", $resource_name, $user_id);

				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$success_message = "Resource submitted successfully!";
					// Clear the form fields on success
					$resource_name = '';
				} else {
					$error_message = "Failed to insert the resource.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "The resource already exists.";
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
    <title>Insert New Resource</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form" onsubmit="return validateResource(this)" novalidate>
        <h1 class="form-title">Insert New Resource</h1>
		
        <div>
            <label for="resource_name">Resource Name:</label>
            <input type="text" id="resource_name" name="resource_name" value="<?= htmlspecialchars($resource_name) ?>" required="required">
        </div>
		
		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" class="button-link">Submit</button>
			<a href="../../view/form_selectors/insert_selector.php" class="button-link">Return to Insert Menu</a>
		</div>
    </form>
</body>
</html>
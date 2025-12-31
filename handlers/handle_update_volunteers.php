<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	// Form submission handling for updating volunteer
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_volunteer'])) {
		$volunteer_id = $_POST['volunteer_id'] ?? '';
		$name = $_POST['name'] ?? '';
		$phone_number = $_POST['phone_number'] ?? '';
		$email = $_POST['email'] ?? '';
		$availability = $_POST['availability'] ?? '';
		$preferred_contact_method = $_POST['preferred_contact_method'] ?? '';
		$comments = $_POST['comments'] ?? '';
		$is_active = $_POST['is_active'] ?? '';

		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($volunteer_id)) {
			$error_message = "Volunteer ID is missing.";
			$okay = false;
		}

		if (empty($name)) {
			$error_message = "Please enter the volunteer's name.";
			$okay = false;
		}

		if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$error_message = "Please enter a valid email address.";
			$okay = false;
		}

		if (empty($preferred_contact_method)) {
			$error_message = "Please select a preferred contact method.";
			$okay = false;
		}

		if ($is_active === '') {
			$error_message = "Please specify if the volunteer is active.";
			$okay = false;
		}

		// If all validations passed, update the volunteer
		if ($okay) {
			try {
				require_once(__DIR__ . '/../config/DB_Connection.php');

				$sql = "UPDATE volunteers 
						SET name = ?, phone_number = ?, email = ?, availability = ?, preferred_contact_method = ?, comments = ?, is_active = ?, updated_at = CURRENT_TIMESTAMP, updated_by = ? 
						WHERE volunteer_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("ssssssiii", $name, $phone_number, $email, $availability, $preferred_contact_method, $comments, $is_active, $user_id, $volunteer_id);

				$stmt->execute();

				if ($stmt->affected_rows > 0) {
					$success_message = "Volunteer updated successfully!";
				} else {
					$error_message = "No changes made or volunteer ID not found.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = '';
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "A volunteer with this name and email already exists.";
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
    <title>Update Volunteer Result</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
    <div class="result-container">
        <h1 class="form-title">Update Volunteer Result</h1>

        <?php require_once(__DIR__ . '/../includes/display_message.php'); ?>

        <div class="button-row">
            <a href="../forms/update/update_volunteer.php" class="button-link">Update Another Volunteer</a>
            <a href="../view/form_selectors/update_selector.php" class="button-link">Return to Update Selector</a>
        </div>
    </div>
</body>
</html>

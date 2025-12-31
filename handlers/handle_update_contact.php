<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	// Form submission handling for updating contact
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_contact'])) {
		$contact_id = $_POST['contact_id'] ?? '';
		$contact_category = $_POST['contact_category'] ?? '';
		$name = $_POST['name'] ?? '';
		$address1 = $_POST['address1'] ?? '';
		$address2 = $_POST['address2'] ?? '';
		$phone_number = $_POST['phone_number'] ?? '';
		$email = $_POST['email'] ?? '';

		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($contact_id)) {
			$error_message = "Contact ID is missing.";
			$okay = false;
		}

		if (empty($contact_category)) {
			$error_message = "Please select a category.";
			$okay = false;
		}

		if (empty($name)) {
			$error_message = "Please enter the contact name.";
			$okay = false;
		}

		if (empty($address1)) {
			$error_message = "Please enter the first address line.";
			$okay = false;
		}
		
		if (empty($address2)) {
			$error_message = "Please enter the second address line.";
			$okay = false;
		}
		
		// Need either an email or phone number 
		if (empty($email) && empty($phone_number)) {
			$error_message = "Please provide at least an email address or a phone number.";
			$okay = false;
		}
		
		if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$error_message = "Please enter a valid email address.";
			$okay = false;
		}
		
		if (!empty($phone_number) && !preg_match('/^\d{3}-\d{3}-\d{4}$/', $phone_number)) {
			$error_message = "Please enter a valid phone number (e.g., 123-456-7890) or leave it blank.";
			$okay = false;
		}

		// If all validations passed, update the contact
		if ($okay) {
			try {
				$sql = "UPDATE contacts 
						SET contact_category = ?, name = ?, address1 = ?, address2 = ?, 
							phone_number = ?, email = ?, updated_at = CURRENT_TIMESTAMP, updated_by = ? 
						WHERE contact_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("ssssssii", $contact_category, $name, $address1, $address2, 
								  $phone_number, $email, $user_id, $contact_id);

				$stmt->execute();

				if ($stmt->affected_rows > 0) {
					$success_message = "Contact updated successfully!";
				} else {
					$error_message = "No changes made or contact ID not found.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = '';
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "A contact with this category and name already exists.";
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
    <title>Update Contact Result</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
    <div class="result-container">
        <h1 class="form-title">Update Contact Result</h1>
		
        <?php require_once(__DIR__ . '/../includes/display_message.php'); ?>
		
        <div class="button-row">
			<a href="../forms/update/update_contact.php" class="button-link">Update Another Contact</a>
            <a href="../view/form_selectors/update_selector.php" class="button-link">Return to Update Selector</a>
        </div>
    </div>
</body>
</html>
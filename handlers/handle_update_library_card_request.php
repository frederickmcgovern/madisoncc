<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	// Form submission handling for updating library card request
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_library_card_request'])) {
		$request_id = $_POST['request_id'] ?? '';
		$full_name = $_POST['full_name'] ?? '';
		$email = $_POST['email'] ?? '';
		$phone_number = $_POST['phone_number'] ?? '';
		$address = $_POST['address'] ?? '';
		$is_active = $_POST['is_active'] ?? '';

		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($request_id)) {
			$error_message = "Library card request ID is missing.";
			$okay = false;
		}
		
		if (empty($full_name)) {
			$error_message = "Please enter the full name.";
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
		
		if (empty($address)) {
			$error_message = "Please enter the address.";
			$okay = false;
		}
		
		if ($is_active !== "0" && $is_active !== "1") {
			$error_message = "Please select a valid active status.";
			$okay = false;
		}

		// If all validations passed, update the library card request
		if ($okay) {
			try {
				require_once(__DIR__ . '/../config/DB_Connection.php');

				$sql = "UPDATE library_card_requests 
						SET full_name = ?, email = ?, phone_number = ?, address = ?, is_active = ?, updated_at = CURRENT_TIMESTAMP, updated_by = ? 
						WHERE request_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("ssssiii", $full_name, $email, $phone_number, $address, $is_active, $user_id, $request_id);

				$stmt->execute();
				
				// Generate library card number: first initial + last name + request_id
				$firstInitial = strtolower(substr($full_name, 0, 1));
				$lastName = strtolower(preg_replace('/^.*\s/', '', $full_name));
				$card_number = $firstInitial . $lastName . $request_id;

				// Update the record with the new card number
				$updateSql = "UPDATE library_card_requests SET card_number = ? WHERE request_id = ?";
				$updateStmt = $dbc->prepare($updateSql);
				$updateStmt->bind_param("si", $card_number, $request_id);
				$updateStmt->execute();
				$updateStmt->close();

				if ($stmt->affected_rows > 0) {
					$success_message = "Library card request updated successfully!";
				} else {
					$error_message = "No changes made or card ID not found.";
				}
				
				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = '';
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "A request with this name, email and address already exists.";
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
    <title>Update Library Card Request Result</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
    <div class="result-container">
        <h1 class="form-title">Update Library Card Request Result</h1>

        <?php require_once(__DIR__ . '/../includes/display_message.php'); ?>

        <div class="button-row">
            <a href="../forms/update/update_library_card_request.php" class="button-link">Update Another Request</a>
            <a href="../view/form_selectors/update_selector.php" class="button-link">Return to Update Selector</a>
        </div>
    </div>
</body>
</html>

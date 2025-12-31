<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$full_name = $_POST['full_name'] ?? '';
	$email = $_POST['email'] ?? '';
	$phone_number = $_POST['phone_number'] ?? '';
	$address = $_POST['address'] ?? '';
	$is_active = 1;

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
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

		// If all validations passed, we can then insert the library card request
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO library_card_requests (full_name, email, phone_number, address, is_active, created_by) 
						VALUES (?, ?, ?, ?, ?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("ssssii", $full_name, $email, $phone_number, $address, $is_active, $user_id);

				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$request_id = $dbc->insert_id;

					// Generate library card number - first initial + last name + request_id
					$firstInitial = strtolower(substr($full_name, 0, 1));
					$lastName = strtolower(preg_replace('/^.*\s/', '', $full_name));
					$card_number = $firstInitial . $lastName . $request_id;

					// Update record to attach the library card_number
					$updateSql = "UPDATE library_card_requests SET card_number = ? WHERE request_id = ?";
					$updateStmt = $dbc->prepare($updateSql);
					$updateStmt->bind_param("si", $card_number, $request_id);
					$updateStmt->execute();
					$updateStmt->close();			
					
					$success_message = "Library card request submitted successfully! Your library card number is: " . $card_number;
					// Clear the form fields on success
					$full_name = '';
					$email = '';
					$phone_number = '';
					$address = '';
					$is_active = '';
				} else {
					$error_message = "Failed to insert the library card request.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "The library card request already exists.";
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
    <title>Insert Library Card Request</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form" onsubmit="return validateLibraryCard(this)" novalidate>
        <h1 class="form-title">Insert Library Card Request</h1>
		
        <div>
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($full_name) ?>" required="required">
        </div>
		
        <div>
            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required="required">
        </div>
		
		<div>
			<label for="phone_number">Phone Number (include dashes):</label>
			<input type="tel" id="phone_number" name="phone_number" pattern="^\d{3}-\d{3}-\d{4}$" placeholder="123-456-7890" 
				   value="<?= htmlspecialchars($phone_number) ?>">
		</div>
			
        <div>
            <label for="address">Address:</label>
            <input type="text" id="address" name="address" value="<?= htmlspecialchars($address) ?>" required="required">
        </div>
		
		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" class="button-link">Submit</button>
			<a href="../../view/form_selectors/insert_selector.php" class="button-link">Return to Insert Menu</a>
		</div>
    </form>
</body>
</html>
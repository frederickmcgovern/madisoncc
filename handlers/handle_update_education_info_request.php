<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	// Form submission handling for updating education info request
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_education_info_request'])) {
		$edu_id = $_POST['edu_id'] ?? '';
		$name = $_POST['name'] ?? '';
		$email = $_POST['email'] ?? '';
		$phone_number = $_POST['phone_number'] ?? '';
		$address = $_POST['address'] ?? '';
		$vendor = $_POST['vendor'] ?? '';
		$comments = $_POST['comments'] ?? '';

		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($edu_id)) {
			$error_message = "Education info request ID is missing.";
			$okay = false;
		}
		
		if (empty($name)) {
			$error_message = "Please enter the name.";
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
		
		if (empty($vendor)) {
			$error_message = "Please enter the vendor.";
			$okay = false;
		}

		// If all validations passed, update the education info request
		if ($okay) {
			try {
				require_once(__DIR__ . '/../config/DB_Connection.php');

				$sql = "UPDATE education 
						SET name = ?, email = ?, phone_number = ?, address = ?, vendor = ?, comments = ?, updated_at = CURRENT_TIMESTAMP, updated_by = ? 
						WHERE edu_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("ssssssii", $name, $email, $phone_number, $address, $vendor, $comments, $user_id, $edu_id);

				$stmt->execute();

				if ($stmt->affected_rows > 0) {
					$success_message = "Education info request updated successfully!";
				} else {
					$error_message = "No changes made or ID not found.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = '';
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "A request with this name and email already exists.";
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
    <title>Update Education Info Request Result</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
    <div class="result-container">
        <h1 class="form-title">Update Education Info Request Result</h1>

        <?php require_once(__DIR__ . '/../includes/display_message.php'); ?>

        <div class="button-row">
            <a href="../forms/update/update_education_info_request.php" class="button-link">Update Another Request</a>
            <a href="../view/form_selectors/update_selector.php" class="button-link">Return to Update Selector</a>
        </div>
    </div>
</body>
</html>

<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');
	
	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	
	$name = $_POST['name'] ?? '';
	$email = $_POST['email'] ?? '';
	$phone_number = $_POST['phone_number'] ?? '';
	$address = $_POST['address'] ?? '';
	$vendor = $_POST['vendor'] ?? '';
	$comments = $_POST['comments'] ?? '';

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($name)) {
			$error_message = "Please enter your name.";
			$okay = false;
		}

		if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$error_message = "Please enter a valid email address.";
			$okay = false;
		}
		
		if (!empty($phone_number) && !preg_match('/^\d{3}-\d{3}-\d{4}$/', $phone_number)) {
			$error_message = "Please enter a valid phone number (e.g., 123-456-7890).";
			$okay = false;
		}
		
		if (empty($address)) {
			$error_message = "Please enter your address.";
			$okay = false;
		}
		
		$valid_options = ['Gridstone Inc', 'Valley Strong', 'Bison', 'Fremont'];
		if (!in_array($vendor, $valid_options)) {
			$error_message = "Please select a valid vendor option.";
			$okay = false;
		}

        if (empty($comments)) {
            $error_message = "Please enter comments.";
            $okay = false;
			
        }
		
		// If all validations passed, we can then insert the recommendation
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO education (name, email, phone_number, address, vendor, comments, created_by) 
						VALUES (?, ?, ?, ?, ?, ?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("ssssssi", $name, $email, $phone_number, $address, $vendor, $comments, $user_id);

				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$success_message = "Education Info Request submitted successfully!";
					// Clear the form fields on success
					$name = '';
					$email = '';
					$phone_number = '';
					$address = '';
					$vendor = '';
					$comments = '';
				} else {
					$error_message = "Failed to insert the book recommendation.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "The request already exists.";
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
    <title>Insert Education Info Request</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form" onsubmit="return validateEducationInfoRequest(this)">
		<h1 class="form-title">Insert New Education Info Request</h1>


        <div>
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required="required">
        </div>
		
        <div>
            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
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
		
        <div>
			<label for="item">Select an Vendor</label>
			<select id="vendor" name="vendor" required>
				<option value="" disabled selected>Select an option</option>
				<option value="Gridstone Inc">Gridstone Inc</option>
				<option value="Valley Strong">Valley Strong</option>
				<option value="Bison">Bison</option>
				<option value="Fremont">Fremont</option>
			</select>
        </div>
		
        <div>
            <label for="comments">Comments:</label>
            <input type="text" id="comments" name="comments" value="<?= htmlspecialchars($comments) ?>" required="required">
        </div>
		
		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" class="button-link">Submit</button>
			<a href="../../view/form_selectors/insert_selector.php" class="button-link">Return to Insert Menu</a>
		</div>
    </form>
</body>
</html>
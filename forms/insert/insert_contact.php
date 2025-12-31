<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$contact_category = $_POST['contact_category'] ?? '';
	$name = $_POST['name'] ?? '';
	$address1 = $_POST['address1'] ?? '';
	$address2 = $_POST['address2'] ?? '';
	$phone_number = $_POST['phone_number'] ?? '';
	$email = $_POST['email'] ?? '';

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($contact_category)) {
			$error_message = "Please select a category.";
			$okay = false;
		}

		if (empty($name)) {
			$error_message = "Please enter the contact name.";
			$okay = false;
		}

		if (empty($address1)) {
			$error_message = "Please enter the street.";
			$okay = false;
		}
		
		if (empty($address2)) {
			$error_message = "Please enter the city state and zipcode.";
			$okay = false;
		}
		
		// Need either an email or phone number 
		if (empty($email) && empty($phone_number)) {
			$error_message = "Please enter at least an email or a phone number.";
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

		// If all validations passed, we can then insert the contact
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO contacts (contact_category, name, address1, address2, phone_number, email, created_by) 
						VALUES (?, ?, ?, ?, ?, ?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("ssssssi", $contact_category, $name, $address1, $address2, $phone_number, $email, $user_id);

				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$success_message = "Contact submitted successfully!";
					// Clear the form fields on success
					$contact_category = '';
					$name = '';
					$address1 = '';
					$address2 = '';
					$phone_number = '';
					$email = '';
				} else {
					$error_message = "Failed to insert the contact.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "The contact already exists.";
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
    <title>Insert New Contact</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form" onsubmit="return validateContact(this)" novalidate>
        <h1 class="form-title">Insert New Contact</h1>
		
        <div>
            <label for="contact_category">Category:</label>
            <select id="contact_category" name="contact_category" required="required">
                <option value="">-- Select a Category --</option>
                <option value="Homepage" <?= $contact_category === 'Homepage' ? 'selected' : '' ?>>Homepage</option>
                <option value="Library" <?= $contact_category === 'Library' ? 'selected' : '' ?>>Library</option>
                <option value="Education" <?= $contact_category === 'Education' ? 'selected' : '' ?>>Education</option>
                <option value="Humanitarian" <?= $contact_category === 'Humanitarian' ? 'selected' : '' ?>>Humanitarian</option>
            </select>
        </div>
		
        <div>
            <label for="name">Contact Name:</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required="required">
        </div>
		
        <div>
            <label for="address1">Street:</label>
            <input type="text" id="address1" name="address1" value="<?= htmlspecialchars($address1) ?>" required="required">
        </div>
		
        <div>
            <label for="address2">City, State Zipcode:</label>
            <input type="text" id="address2" name="address2" value="<?= htmlspecialchars($address2) ?>">
        </div>
		
	    <div>
			<label for="phone_number">Phone Number (include dashes):</label>
			<input type="tel" id="phone_number" name="phone_number" pattern="^\d{3}-\d{3}-\d{4}$" placeholder="123-456-7890" 
				   value="<?= htmlspecialchars($phone_number) ?>">
		</div>
		
        <div>
            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
        </div>
		
		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" class="button-link">Submit</button>
			<a href="../../view/form_selectors/insert_selector.php" class="button-link">Return to Insert Menu</a>
		</div>
    </form>
</body>
</html>
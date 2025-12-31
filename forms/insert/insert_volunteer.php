<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$name = $_POST['name'] ?? '';
	$email = $_POST['email'] ?? '';
	$phone_number = $_POST['phone_number'] ?? '';
	$availability = $_POST['availability'] ?? '';
	$preferred_contact_method = $_POST['preferred_contact_method'] ?? '';
	$comments = $_POST['comments'] ?? '';
	$is_active = $_POST['is_active'] ?? '';

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($name)) {
			$error_message = "Please enter the volunteer's full name.";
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

		if (empty($preferred_contact_method)) {
			$error_message = "Please select a preferred contact method.";
			$okay = false;
		} 
		
		if ($preferred_contact_method === 'Phone' && empty($phone_number)) {
			$error_message = "You selected Phone as your preferred contact method, but did not enter a phone number.";
			$okay = false;
		}

		if (!isset($_POST['is_active']) || $_POST['is_active'] === '') {
			$error_message = "Please select whether the volunteer is active.";
			$okay = false;
		} else {
			$valid_values = ['1', '0'];
			if (!in_array($_POST['is_active'], $valid_values)) {
				$error_message = "Invalid value selected for 'Active Volunteer?'.";
				$okay = false;
			} else {
				$is_active = (int) $_POST['is_active'];
			}
		}

		// If all validations passed, we can then insert the volunteer
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO volunteers (name, email, phone_number, availability, preferred_contact_method, comments, is_active, created_by) 
						VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("ssssssii", $name, $email, $phone_number, $availability, $preferred_contact_method, $comments, $is_active, $user_id);

				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$success_message = "Volunteer submitted successfully!";
					// Clear the form fields on success
					$name = '';
					$email = '';
					$phone_number = '';
					$availability = '';
					$preferred_contact_method = '';
					$comments = '';
					$is_active = '';
				} else {
					$error_message = "Failed to insert the volunteer.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "The volunteer already exists.";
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
    <title>Insert New Volunteer</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form" onsubmit="return validateVolunteer(this)" novalidate>
        <h1 class="form-title">Insert New Volunteer</h1>
		
        <div>
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required="required">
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
            <label for="availability">Availability:</label>
            <input type="text" id="availability" name="availability" value="<?= htmlspecialchars($availability) ?>">
        </div>
		
        <div>
            <label for="preferred_contact_method">Preferred Contact Method:</label>
            <select id="preferred_contact_method" name="preferred_contact_method" required="required">
                <option value="">-- Select Contact Method --</option>
                <option value="Phone" <?= $preferred_contact_method === 'Phone' ? 'selected' : '' ?>>Phone</option>
                <option value="Email" <?= $preferred_contact_method === 'Email' ? 'selected' : '' ?>>Email</option>
                <option value="Text" <?= $preferred_contact_method === 'Text' ? 'selected' : '' ?>>Text</option>
            </select>
        </div>
		
        <div>
            <label for="comments">Comments:</label><br>
            <textarea id="comments" name="comments" rows="4" cols="50"><?= htmlspecialchars($comments) ?></textarea>
        </div>
		
        <div>
            <label for="is_active">Active Volunteer?</label>
            <select id="is_active" name="is_active" required="required">
                <option value="">-- Select --</option>
                <option value="1" <?= $is_active === 1 ? 'selected' : '' ?>>Yes</option>
                <option value="0" <?= $is_active === 0 ? 'selected' : '' ?>>No</option>
            </select>
        </div>
		
		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" class="button-link">Submit</button>
			<a href="../../view/form_selectors/insert_selector.php" class="button-link">Return to Insert Menu</a>
		</div>
    </form>
</body>
</html>
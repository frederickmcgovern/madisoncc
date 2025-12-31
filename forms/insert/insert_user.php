<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$username = $_POST['username'] ?? '';
	$email = $_POST['email'] ?? '';
	$password = $_POST['password'] ?? '';

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($username)) {
			$error_message = "Please enter a username.";
			$okay = false;
		}

		if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$error_message = "Please enter a valid email address.";
			$okay = false;
		}

		if (empty($password)) {
			$error_message = "Please enter a password.";
			$okay = false;
		} elseif (strlen($password) < 8) {
			$error_message = "Password must be at least 8 characters long.";
			$okay = false;
		}

		// If all validations passed, we can then insert the user
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$password_hash = password_hash($password, PASSWORD_DEFAULT);
				$sql = "INSERT INTO users (username, email, password_hash, created_by) 
						VALUES (?, ?, ?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("sssi", $username, $email, $password, $user_id);

				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$success_message = "User submitted successfully!";
					// Clear the form fields on success
					$username = '';
					$email = '';
					$password = '';
				} else {
					$error_message = "Failed to insert the user.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "The username or email already exists.";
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
    <title>Insert New User</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form" onsubmit="return validateUser(this)" novalidate>
        <h1 class="form-title">Insert New User</h1>
        <div>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" required="required">
        </div>
		
        <div>
            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required="required">
        </div>
		
        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required="required">
        </div>
		
		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" class="button-link">Submit</button>
			<a href="../../view/form_selectors/insert_selector.php" class="button-link">Return to Insert Menu</a>
		</div>
    </form>
</body>
</html>
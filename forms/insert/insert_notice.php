<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';
	$message = $_POST['message'] ?? '';
	$start_date = $_POST['start_date'] ?? '';
	$end_date = $_POST['end_date'] ?? '';

	// Form submission handling
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($message)) {
			$error_message = "Please enter the notice message.";
			$okay = false;
		}

		if (!empty($date) && !strtotime($date)) {
			$error_message = "Please enter a valid start date.";
			$okay = false;
		}

		if (empty($end_date)) {
			$error_message = "Please select an end date.";
			$okay = false;
		} elseif (strtotime($end_date) < strtotime($start_date)) {
			$error_message = "End date must be after start date.";
			$okay = false;
		}

		// If all validations passed, we can then insert the notice
		if ($okay) {
			// Use try catch logic to handle errors or catch duplicate entries
			try {
				$sql = "INSERT INTO notices (message, start_date, end_date, created_by) 
						VALUES (?, ?, ?, ?)";

				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("sssi", $message, $start_date, $end_date, $user_id);

				$stmt->execute(); // Execute the statement

				// Check if the insert actually affected any rows
				if ($stmt->affected_rows > 0) {
					$success_message = "Notice submitted successfully!";
					// Clear the form fields on success
					$message = '';
					$start_date = '';
					$end_date = '';
				} else {
					$error_message = "Failed to insert the notice.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = ''; // Clear success message in case it was set
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "The notice already exists.";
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
    <title>Insert Notice</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
	<script src="/madisoncc/javascript/validation.js"></script>
</head>
<body>
	<form action="" method="post" class="view-form" onsubmit="return validateNotice(this)" novalidate>
        <h1 class="form-title">Insert Notice</h1>
		
        <div>
            <label for="message">Notice Message:</label><br>
            <textarea id="message" name="message" rows="4" cols="50" required="required"><?= htmlspecialchars($message) ?></textarea>
        </div>
		
        <div>
            <label for="start_date">Start Date:</label>
            <input type="date" id="start_date" name="start_date" value="<?= htmlspecialchars($start_date) ?>" required="required">
        </div>
		
        <div>
            <label for="end_date">End Date:</label>
            <input type="date" id="end_date" name="end_date" value="<?= htmlspecialchars($end_date) ?>" required="required">
        </div>
		
		<?php require_once(__DIR__ . '/../../includes/display_message.php'); ?>

		<div class="button-row">
			<button type="submit" class="button-link">Submit</button>
			<a href="../../view/form_selectors/insert_selector.php" class="button-link">Return to Insert Menu</a>
		</div>
    </form>
</body>
</html>

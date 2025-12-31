<?php
	// Include session and access control checks
	require_once(__DIR__ . '/../includes/session_check.php');

	// Initialize variables for form submission
	$success_message = '';
	$error_message = '';

	// Form submission handling for updating event
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_event'])) {
		$event_id     = $_POST['event_id'] ?? '';
		$name         = $_POST['name'] ?? '';
		$date         = $_POST['date'] ?? '';
		$time         = $_POST['time'] ?? '';
		$category     = $_POST['category'] ?? '';
		$location     = $_POST['location'] ?? '';
		$phone_number = $_POST['phone_number'] ?? '';

		$okay = true;
		$user_id = $_SESSION['user_id'];

		// Complete all validation checks
		if (empty($event_id)) {
			$error_message = "Event ID is missing.";
			$okay = false;
		}

		if (empty($name)) {
			$error_message = "Please enter the event name.";
			$okay = false;
		}

		if (empty($date)) {
			$error_message = "Please enter the event date.";
			$okay = false;
		}

		if (empty($time)) {
			$error_message = "Please enter the event time.";
			$okay = false;
		}

		if (empty($category)) {
			$error_message = "Please select a category.";
			$okay = false;
		}

		if (empty($location)) {
			$error_message = "Please enter the event location.";
			$okay = false;
		}

		if (!empty($phone_number) && !preg_match('/^\d{3}-\d{3}-\d{4}$/', $phone_number)) {
			$error_message = "Please enter a valid phone number (e.g., 123-456-7890) or leave it blank.";
			$okay = false;
		}

		// If all validations passed, update the event
		if ($okay) {
			try {
				$sql = "UPDATE events 
						SET name = ?, date = ?, time = ?, category = ?, location = ?, phone_number = ?, 
							updated_at = CURRENT_TIMESTAMP, updated_by = ? 
						WHERE event_id = ?";
				$stmt = $dbc->prepare($sql);
				$stmt->bind_param("ssssssii", $name, $date, $time, $category, $location, $phone_number, $user_id, $event_id);

				$stmt->execute();

				if ($stmt->affected_rows > 0) {
					$success_message = "Event updated successfully!";
				} else {
					$error_message = "No changes made or event ID not found.";
				}

				$stmt->close();
			} catch (mysqli_sql_exception $e) {
				$success_message = '';
				if (str_contains($e->getMessage(), 'Duplicate entry')) {
					$error_message = "An event with this name, date, time and location may already exist.";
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
    <title>Update Event Result</title>
    <link rel="stylesheet" href="/madisoncc/styles/style.css">
</head>
<body>
    <div class="result-container">
        <h1 class="form-title">Update Event Result</h1>
		
        <?php require_once(__DIR__ . '/../includes/display_message.php'); ?>
		
        <div class="button-row">
			<a href="../forms/update/update_event.php" class="button-link">Update Another Event</a>
            <a href="../view/form_selectors/update_selector.php" class="button-link">Return to Update Selector</a>
        </div>
    </div>
</body>
</html>